<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MateriaService
{
    /**
     * Retorna todos os grades de um tipo de matéria com preços do Universalis.
     * $typeKey → chave em config('materia.types'), ex: 'heavens_eye'
     */
    public function getMateriaTypeData(string $typeKey, string $server = 'North-America'): array
    {
        $ids = config("materia.types.{$typeKey}");
        if (empty($ids)) return [];

        $itemData = $this->getItemDetailsFromDb($ids);
        $prices   = $this->getMarketPrices($ids, $server);

        $result = [];
        foreach ($ids as $id) {
            $result[] = [
                'id'       => $id,
                'name'     => $itemData[$id]['name'] ?? "Materia (ID: {$id})",
                'icon'     => $itemData[$id]['icon'] ?? null,
                'type'     => $itemData[$id]['type'] ?? $typeKey,
                'tier'     => $itemData[$id]['tier'] ?? null,
                'minPrice' => $prices[$id]['minPrice'] ?? null,
                'listings' => $prices[$id]['listings'] ?? [],
            ];
        }

        return $result;
    }

    /**
     * Retorna os 7 tipos base (Grade I de cada tipo) para o index.
     * Lê do banco de dados.
     */
    public function getBaseMateriaList(): array
    {
        $baseIds = config('materia.types.all-1', []);
        return $this->getItemDetailsFromDb($baseIds);
    }

    /**
     * Determina o typeKey de um tipo a partir do ID do Grade I.
     * Ex: 5664 → 'heavens_eye'
     */
    public function resolveTypeKey(int $gradeOneId): ?string
    {
        foreach (config('materia.types') as $key => $ids) {
            if ($key === 'all-1') continue;
            if ((int) ($ids[0] ?? null) === $gradeOneId) {
                return $key;
            }
        }
        return null;
    }

    // -------------------------------------------------------------------------

    /**
     * Lê name/icon/type/tier do banco local para uma lista de IDs.
     */
    protected function getItemDetailsFromDb(array $ids): array
    {
        $rows = \App\Models\Materia::whereIn('id', $ids)->get()->keyBy('id');
        $details = [];
        foreach ($ids as $id) {
            $m = $rows->get($id);
            $details[$id] = [
                'id'   => $id,
                'name' => $m?->name,
                'icon' => $m?->icon,
                'type' => $m?->type,
                'tier' => $m?->tier,
            ];
        }
        return $details;
    }

    /**
     * Busca preços mínimos no Universalis para uma lista arbitrária de IDs.
     * Cache de 10 minutos.
     */
    public function getMarketPrices(array $ids, string $server): array
    {
        sort($ids);
        $idsStr   = implode(',', $ids);
        $cacheKey = "universalis_{$server}_{$idsStr}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($server, $idsStr) {
            $prices = [];
            try {
                $response = Http::timeout(10)
                    ->get("https://universalis.app/api/v2/{$server}/{$idsStr}");

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['items'])) {
                        $items = $data['items'];
                    } elseif (isset($data['itemID'])) {
                        $items = [$data['itemID'] => $data];
                    } else {
                        $items = [];
                    }

                    foreach ($items as $itemId => $itemData) {
                        $prices[(int) $itemId] = [
                            'minPrice' => $itemData['minPrice'] ?? null,
                            'listings' => $this->parseTopListings($itemData['listings'] ?? []),
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error("MateriaService: Universalis error: " . $e->getMessage());
            }
            return $prices;
        });
    }

    /**
     * Extrai os top 3 listings mais baratos com mundo.
     */
    protected function parseTopListings(array $listings, int $limit = 3): array
    {
        return collect($listings)
            ->sortBy('pricePerUnit')
            ->take($limit)
            ->map(fn($l) => [
                'world'    => $l['worldName'] ?? null,
                'price'    => (int) ($l['pricePerUnit'] ?? 0),
                'quantity' => (int) ($l['quantity'] ?? 1),
            ])
            ->values()
            ->toArray();
    }
}
