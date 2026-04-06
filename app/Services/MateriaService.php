<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MateriaService
{
    /**
     * Predefined list of Heaven's Eye Materia IDs (Grades I through XII).
     * @var array
     */
    protected array $heavensEyeIds;
    /**
     * Predefined list of base Materia IDs(Grade I).
     *
     * @var array
     */
    protected array $materiaIIds;

    public function __construct()
    {
        $this->heavensEyeIds = config('materia.types.heavens_eye');
        $this->materiaIIds = config('materia.types.all-1');
    }

    /**
     * Fetch all Heaven's Eye Materia with market data.
     *
     * @param string $server
     * @return array
     */
    public function getHeavensEyeData(string $server = 'North-America'): array
    {
        $itemData = $this->getItemDetails($this->heavensEyeIds);
        $prices = $this->getMarketPrices($server);

        $result = [];

        foreach ($this->heavensEyeIds as $id) {
            $result[] = [
                'id' => $id,
                'name' => $itemData[$id]['name'] ?? "Heaven's Eye Materia (ID: $id)",
                'icon' => $itemData[$id]['icon'] ?? null,
                'minPrice' => $prices[$id]['minPrice'] ?? null,
            ];
        }

        return $result;
    }

    /**
     * Fetch static item details (name, icon) from the local Database.
     */
    protected function getItemDetails(array $materiaList): array
    {
        $materias = \App\Models\Materia::whereIn('id', $materiaList)->get();
        $details = [];

        foreach ($materias as $materia) {
            $details[$materia->id] = [
                'name' => $materia->name,
                'icon' => $materia->icon,
            ];
        }

        return $details;
    }

    /**
     * Fetch basic information of the base materias from the XIVAPI
     */
    public function getMateriaDetails(string $server = 'North-America') {
        $idsStr = implode(',', $this->materiaIIds);
        $cacheKey = "base_materia_info_{$idsStr}";

        return Cache::rememberForever($cacheKey, function () use ($idsStr) {
            $info = [];
            try {

                // XIVAPI bulk endpoint
                $response = Http::timeout(10)->get("https://xivapi.com/item?ids={$idsStr}&columns=Name,Icon,ID");

                if ($response->successful()) {
                    $data = $response->json();
                    // Unresolved/invalid IDs array check
                    if(isset($data['Results'])) {
                        foreach ($data['Results'] as $itemId => $itemData) {
                            $info[$itemId] = [
                                'id' => $itemData['ID'],
                                'name' => $itemData['Name'],
                                'icon' => "https://xivapi.com".$itemData['Icon'],
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error("Failed to fetch XIVAPI bulk info: " . $e->getMessage());
            }
            return $info;
        });
    }
//    public function getMateriaList(string $server = 'North-America'): array
//    {
//
//    }

    /**
     * Fetch current market prices from Universalis, cached for 10 minutes.
     */
    protected function getMarketPrices(string $server): array
    {
        $idsStr = implode(',', $this->heavensEyeIds);
        $cacheKey = "universalis_prices_{$server}_{$idsStr}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($server, $idsStr) {
            $prices = [];
            try {
                // Universalis bulk endpoint
                $response = Http::timeout(10)->get("https://universalis.app/api/v2/{$server}/{$idsStr}");

                if ($response->successful()) {
                    $data = $response->json();

                    // Unresolved/invalid IDs array check
                    if (isset($data['items'])) {
                        foreach ($data['items'] as $itemId => $itemData) {
                            $prices[$itemId] = [
                                'minPrice' => $itemData['minPrice'] ?? null
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error("Failed to fetch Universalis bulk prices: " . $e->getMessage());
            }

            return $prices;
        });
    }
}
