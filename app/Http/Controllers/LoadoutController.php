<?php

namespace App\Http\Controllers;

use App\Models\Loadout;
use App\Models\LoadoutGear;
use App\Models\LoadoutMateria;
use App\Models\Materia;
use App\Services\LoadoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoadoutController extends Controller
{
    // Data centers agrupados por localização física
    const SERVERS = [
        'North-America' => ['Aether', 'Crystal', 'Dynamis', 'Primal'],
        'Europe'        => ['Chaos', 'Light'],
        'Japan'         => ['Elemental', 'Gaia', 'Mana', 'Meteor'],
        'Oceania'       => ['Materia'],
    ];

    public function __construct(private LoadoutService $service) {}

    public function index()
    {
        $loadouts = Loadout::latest()->get();

        return view('loadouts.index', compact('loadouts'));
    }

    public function create()
    {
        $gearSlots      = LoadoutService::GEAR_SLOTS;
        $materiaByType  = $this->getMateriaByType();
        $servers        = self::SERVERS;

        return view('loadouts.create', compact('gearSlots', 'materiaByType', 'servers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'server' => 'required|string',
        ]);

        $loadout = Loadout::create([
            'name'   => $request->name,
            'server' => $request->input('server'),
        ]);

        $this->saveGear($loadout, $request->input('gear', []));

        return redirect()->route('loadouts.show', $loadout)->with('success', 'Loadout criado com sucesso!');
    }

    public function show(Loadout $loadout)
    {
        $analysis    = $this->service->calculateCost($loadout);
        $gearSlots   = LoadoutService::GEAR_SLOTS;
        $plannerData = $this->service->buildPlannerData($loadout);
        $dcInfo    = LoadoutService::getDcInfo($loadout->server);
        $regionDcs = $dcInfo['dcs'];

        return view('loadouts.show', compact('loadout', 'analysis', 'gearSlots', 'plannerData', 'regionDcs'));
    }

    public function searchItems(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $cacheKey = 'item_search_' . md5(strtolower($query));

        $results = Cache::remember($cacheKey, now()->addHours(6), function () use ($query) {
            try {
                // 1. Search via Garland Tools (reliable, returns icon numbers)
                $searchResp = Http::timeout(8)->get('https://www.garlandtools.org/api/search.php', [
                    'text' => $query,
                    'type' => 'item',
                ]);

                if (!$searchResp->successful()) return [];

                $hits = collect($searchResp->json() ?? [])
                    ->filter(fn($r) => isset($r['obj']['i'], $r['obj']['n'], $r['obj']['c']))
                    ->take(8)
                    ->values();

                if ($hits->isEmpty()) return [];

                // 2. Bulk-fetch materia slots from XIVAPI
                $ids     = $hits->pluck('obj.i')->implode(',');
                $slotsResp = Http::timeout(8)->get('https://xivapi.com/item', [
                    'ids'     => $ids,
                    'columns' => 'ID,MateriaSlotCount',
                ]);

                $slotsByID = [];
                if ($slotsResp->successful()) {
                    foreach ($slotsResp->json('Results', []) as $item) {
                        $slotsByID[$item['ID']] = (int) ($item['MateriaSlotCount'] ?? 0);
                    }
                }

                // 3. Build icon URL from Garland icon number
                return $hits->map(function ($r) use ($slotsByID) {
                    $id      = (int) $r['obj']['i'];
                    $iconNum = (int) $r['obj']['c'];
                    $folder  = str_pad((int) floor($iconNum / 1000) * 1000, 6, '0', STR_PAD_LEFT);
                    $file    = str_pad($iconNum, 6, '0', STR_PAD_LEFT);

                    return [
                        'id'            => $id,
                        'name'          => $r['obj']['n'],
                        'icon'          => "https://xivapi.com/i/{$folder}/{$file}.png",
                        'materia_slots' => $slotsByID[$id] ?? 0,
                    ];
                })->toArray();

            } catch (\Exception $e) {
                Log::warning("Item search failed: " . $e->getMessage());
                return [];
            }
        });

        return response()->json($results);
    }

    public function shopping(Request $request, Loadout $loadout)
    {
        $confidence = (float) $request->input('confidence', 0.9);
        $confidence = max(0.50, min(0.99, $confidence));

        $owned = array_map('intval', (array) $request->input('owned', []));

        $plan = $this->service->generateShoppingPlan($loadout, $owned, $confidence);

        return response()->json($plan);
    }

    public function edit(Loadout $loadout)
    {
        $loadout->load('gear.materiaSlots');

        $gearSlots     = LoadoutService::GEAR_SLOTS;
        $materiaByType = $this->getMateriaByType();
        $servers       = self::SERVERS;

        // Indexa o gear por slot para facilitar o preenchimento do form
        $gearBySlot = $loadout->gear->keyBy('slot');

        return view('loadouts.edit', compact('loadout', 'gearSlots', 'materiaByType', 'servers', 'gearBySlot'));
    }

    public function update(Request $request, Loadout $loadout)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'server' => 'required|string',
        ]);

        $loadout->update([
            'name'   => $request->name,
            'server' => $request->input('server'),
        ]);

        // Recria gear (delete + insert)
        $loadout->gear()->delete();
        $this->saveGear($loadout, $request->input('gear', []));

        return redirect()->route('loadouts.show', $loadout)->with('success', 'Loadout atualizado!');
    }

    public function destroy(Loadout $loadout)
    {
        $loadout->delete();

        return redirect()->route('loadouts.index')->with('success', 'Loadout removido.');
    }

    // -------------------------------------------------------------------------

    private function saveGear(Loadout $loadout, array $gearData): void
    {
        foreach (LoadoutService::GEAR_SLOTS as $slotKey => $_) {
            $slotData = $gearData[$slotKey] ?? [];
            $itemName = trim($slotData['item_name'] ?? '');

            if ($itemName === '') {
                continue;
            }

            $gear = LoadoutGear::create([
                'loadout_id'    => $loadout->id,
                'slot'          => $slotKey,
                'item_name'     => $itemName,
                'regular_slots' => (int) ($slotData['regular_slots'] ?? 2),
            ]);

            $materiaPositions = $slotData['materia'] ?? [];

            foreach ($materiaPositions as $position => $materiaId) {
                if (empty($materiaId)) {
                    continue;
                }

                LoadoutMateria::create([
                    'gear_id'    => $gear->id,
                    'position'   => (int) $position,
                    'materia_id' => (int) $materiaId,
                ]);
            }
        }
    }

    private function getMateriaByType(): array
    {
        return Materia::orderBy('type')->orderBy('tier')->get()
            ->groupBy('type')
            ->map(fn($group) => $group->values())
            ->toArray();
    }
}
