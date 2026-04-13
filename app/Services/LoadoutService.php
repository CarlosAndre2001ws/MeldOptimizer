<?php

namespace App\Services;

use App\Models\Loadout;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoadoutService
{
    /**
     * Hierarquia completa: Localização Física → Data Center → Mundos.
     * Fonte: na.finalfantasyxiv.com/lodestone/worldstatus/
     */
    const DC_HIERARCHY = [
        'North-America' => [
            'Aether'  => ['Adamantoise', 'Cactuar', 'Faerie', 'Gilgamesh', 'Jenova', 'Midgardsormr', 'Sargatanas', 'Siren'],
            'Crystal' => ['Balmung', 'Brynhildr', 'Coeurl', 'Diabolos', 'Goblin', 'Malboro', 'Mateus', 'Zalera'],
            'Dynamis' => ['Cuchulainn', 'Golem', 'Halicarnassus', 'Kraken', 'Maduin', 'Marilith', 'Rafflesia', 'Seraph'],
            'Primal'  => ['Behemoth', 'Excalibur', 'Exodus', 'Famfrit', 'Hyperion', 'Lamia', 'Leviathan', 'Ultros'],
        ],
        'Europe' => [
            'Chaos' => ['Cerberus', 'Louisoix', 'Moogle', 'Omega', 'Phantom', 'Ragnarok', 'Sagittarius', 'Spriggan'],
            'Light' => ['Alpha', 'Lich', 'Odin', 'Phoenix', 'Raiden', 'Shiva', 'Twintania', 'Zodiark'],
        ],
        'Oceania' => [
            'Materia' => ['Bismarck', 'Ravana', 'Sephirot', 'Sophia', 'Zurvan'],
        ],
        'Japan' => [
            'Elemental' => ['Aegis', 'Atomos', 'Carbuncle', 'Garuda', 'Gungnir', 'Kujata', 'Tonberry', 'Typhon'],
            'Gaia'      => ['Alexander', 'Bahamut', 'Durandal', 'Fenrir', 'Ifrit', 'Ridill', 'Tiamat', 'Ultima'],
            'Mana'      => ['Anima', 'Asura', 'Chocobo', 'Hades', 'Ixion', 'Masamune', 'Pandaemonium', 'Titan'],
            'Meteor'    => ['Belias', 'Mandragora', 'Ramuh', 'Shinryu', 'Unicorn', 'Valefor', 'Yojimbo', 'Zeromus'],
        ],
    ];

    /**
     * Retorna a localização física e os DCs irmãos de um data center.
     * Ex: 'Crystal' → ['region' => 'North-America', 'dcs' => ['Aether','Crystal','Dynamis','Primal']]
     */
    public static function getDcInfo(string $dc): array
    {
        foreach (self::DC_HIERARCHY as $region => $dcs) {
            if (isset($dcs[$dc])) {
                return [
                    'region' => $region,
                    'dcs'    => array_keys($dcs),
                    'worlds' => $dcs[$dc],
                ];
            }
        }
        return ['region' => null, 'dcs' => [], 'worlds' => []];
    }

    /**
     * Taxas de sucesso de overmeld por grade de matéria (fonte: consolegameswiki.com/wiki/Materia).
     * Chave = grade (min com 5 para Grade V+). Valor = [1.º, 2.º, 3.º, 4.º overmeld].
     */
    const OVERMELD_RATES = [
        1 => [0.90, 0.48, 0.28, 0.16],
        2 => [0.82, 0.44, 0.26, 0.16],
        3 => [0.70, 0.38, 0.22, 0.14],
        4 => [0.58, 0.32, 0.20, 0.12],
        5 => [0.17, 0.10, 0.07, 0.05],  // Grade V e superiores
    ];

    /**
     * Grades restritas (VI, VIII, X, XII): só podem ser colocadas no 1.º slot de overmeld.
     */
    const RESTRICTED_GRADES = [6, 8, 10, 12];

    /**
     * Slots de equipamento do personagem FFXIV.
     */
    const GEAR_SLOTS = [
        'weapon'   => 'Weapon (Main Hand)',
        'offhand'  => 'Off-hand (Shield / Sub)',
        'head'     => 'Head',
        'body'     => 'Body',
        'hands'    => 'Hands',
        'legs'     => 'Legs',
        'feet'     => 'Feet',
        'earrings' => 'Earrings',
        'necklace' => 'Necklace',
        'bracelet' => 'Bracelet',
        'ring_l'   => 'Ring (Left)',
        'ring_r'   => 'Ring (Right)',
    ];

    /**
     * Retorna probabilidade de sucesso para uma posição de matéria.
     * Considera: slots regulares (100%), grade da matéria e restrição de grades pares VI+.
     */
    public function getSuccessProbability(int $position, int $regularSlots, int $grade = 9): float
    {
        if ($position <= $regularSlots) {
            return 1.0;
        }

        $overmeldIndex = $position - $regularSlots - 1; // 0-based

        // Grades restritas (VI, VIII, X, XII) só podem ir no 1.º slot de overmeld
        if (in_array($grade, self::RESTRICTED_GRADES) && $overmeldIndex > 0) {
            return 0.0;
        }

        $rateKey = min($grade, 5);
        $rates   = self::OVERMELD_RATES[$rateKey] ?? self::OVERMELD_RATES[5];

        return $rates[$overmeldIndex] ?? 0.0;
    }

    public function isRestrictedGrade(int $grade): bool
    {
        return in_array($grade, self::RESTRICTED_GRADES);
    }

    /**
     * Retorna a quantidade esperada de matérias para um slot.
     * Baseia-se na probabilidade geométrica: E[tentativas] = 1 / p
     */
    public function getExpectedQuantity(float $probability): float
    {
        return $probability > 0 ? 1.0 / $probability : 999.0;
    }

    /**
     * Calcula o custo total esperado do loadout.
     */
    public function calculateCost(Loadout $loadout): array
    {
        $loadout->load('gear.materiaSlots.materia');

        // Coleta todos os IDs de matéria únicos usados no loadout
        $materiaIds = [];
        foreach ($loadout->gear as $gear) {
            foreach ($gear->materiaSlots as $slot) {
                $materiaIds[] = $slot->materia_id;
            }
        }
        $materiaIds = array_values(array_unique($materiaIds));

        if (empty($materiaIds)) {
            return ['gear' => [], 'summary' => [], 'total_expected_cost' => 0, 'prices_available' => false];
        }

        $prices = $this->getMarketPrices($materiaIds, $loadout->server);

        $gearBreakdown = [];
        $summary = [];         // keyed by materia_id
        $totalExpectedCost = 0.0;

        foreach ($loadout->gear as $gear) {
            $slots = [];

            foreach ($gear->materiaSlots as $slot) {
                $grade        = (int) ($slot->materia->tier ?? 9);
                $prob         = $this->getSuccessProbability($slot->position, $gear->regular_slots, $grade);
                $expectedQty  = $this->getExpectedQuantity($prob);
                $unitPrice    = $prices[$slot->materia_id]['minPrice'] ?? null;
                $expectedCost = $unitPrice !== null ? $expectedQty * $unitPrice : null;
                $isRestricted = $this->isRestrictedGrade($grade);
                $invalidSlot  = $isRestricted && $slot->position > $gear->regular_slots + 1;

                $slots[] = [
                    'position'      => $slot->position,
                    'materia_id'    => $slot->materia_id,
                    'materia_name'  => $slot->materia->name ?? "Materia #{$slot->materia_id}",
                    'materia_icon'  => $slot->materia->icon ?? null,
                    'materia_grade' => $grade,
                    'is_regular'    => $slot->position <= $gear->regular_slots,
                    'is_restricted' => $isRestricted,
                    'invalid_slot'  => $invalidSlot,
                    'probability'   => $prob,
                    'expected_qty'  => round($expectedQty, 2),
                    'unit_price'    => $unitPrice,
                    'expected_cost' => $expectedCost !== null ? round($expectedCost, 0) : null,
                ];

                // Acumula no resumo por matéria
                $mid = $slot->materia_id;
                if (!isset($summary[$mid])) {
                    $summary[$mid] = [
                        'materia_id'          => $mid,
                        'materia_name'        => $slot->materia->name ?? "Materia #{$mid}",
                        'materia_icon'        => $slot->materia->icon ?? null,
                        'unit_price'          => $unitPrice,
                        'total_expected_qty'  => 0.0,
                        'total_expected_cost' => 0.0,
                    ];
                }

                $summary[$mid]['total_expected_qty'] += $expectedQty;

                if ($expectedCost !== null) {
                    $summary[$mid]['total_expected_cost'] += $expectedCost;
                    $totalExpectedCost += $expectedCost;
                }
            }

            if (!empty($slots)) {
                $gearBreakdown[] = [
                    'slot'          => $gear->slot,
                    'slot_label'    => self::GEAR_SLOTS[$gear->slot] ?? $gear->slot,
                    'item_name'     => $gear->item_name,
                    'regular_slots' => $gear->regular_slots,
                    'slots'         => $slots,
                ];
            }
        }

        // Arredonda totais do resumo
        foreach ($summary as &$s) {
            $s['total_expected_qty']  = round($s['total_expected_qty'], 2);
            $s['total_expected_cost'] = round($s['total_expected_cost'], 0);
        }

        return [
            'gear'                => $gearBreakdown,
            'summary'             => array_values($summary),
            'total_expected_cost' => round($totalExpectedCost, 0),
            'prices_available'    => !empty($prices),
        ];
    }

    /**
     * Extrai, por matéria, as probabilidades de cada slot no loadout.
     * Usado pelo shopping planner para recalcular quantidades no frontend.
     */
    public function buildPlannerData(Loadout $loadout): array
    {
        $loadout->loadMissing('gear.materiaSlots.materia');

        $planner = [];

        foreach ($loadout->gear as $gear) {
            foreach ($gear->materiaSlots as $slot) {
                $grade = (int) ($slot->materia->tier ?? 9);
                $prob  = $this->getSuccessProbability($slot->position, $gear->regular_slots, $grade);
                $mid   = $slot->materia_id;

                if (!isset($planner[$mid])) {
                    $planner[$mid] = [
                        'materia_id'   => $mid,
                        'materia_name' => $slot->materia->name ?? "Materia #{$mid}",
                        'materia_icon' => $slot->materia->icon ?? null,
                        'slot_probs'   => [],
                    ];
                }

                $planner[$mid]['slot_probs'][] = (float) $prob;
            }
        }

        return array_values($planner);
    }

    /**
     * Gera o plano de compra agrupado por data center.
     * Retorna para cada DC: quais matérias comprar, qty e custo.
     */
    public function generateShoppingPlan(Loadout $loadout, array $owned, float $confidence): array
    {
        $loadout->load('gear.materiaSlots.materia');

        // 1. Calcular quantidades necessárias na confiança selecionada
        $neededByMateria = [];
        $materiaInfo     = [];

        foreach ($loadout->gear as $gear) {
            foreach ($gear->materiaSlots as $slot) {
                $grade = (int) ($slot->materia->tier ?? 9);
                $prob  = $this->getSuccessProbability($slot->position, $gear->regular_slots, $grade);
                $mid   = $slot->materia_id;

                $qty = $prob >= 1.0
                    ? 1
                    : ($prob <= 0.0 ? 0 : (int) ceil(log(1 - $confidence) / log(1 - $prob)));

                $neededByMateria[$mid] = ($neededByMateria[$mid] ?? 0) + $qty;

                if (!isset($materiaInfo[$mid])) {
                    $materiaInfo[$mid] = [
                        'name' => $slot->materia->name ?? "Materia #{$mid}",
                        'icon' => $slot->materia->icon ?? null,
                    ];
                }
            }
        }

        // 2. Subtrair o que o usuário já possui
        $toBuy = [];
        foreach ($neededByMateria as $mid => $qty) {
            $remaining = max(0, $qty - (int) ($owned[$mid] ?? 0));
            if ($remaining > 0) {
                $toBuy[$mid] = [
                    'qty'  => $remaining,
                    'name' => $materiaInfo[$mid]['name'],
                    'icon' => $materiaInfo[$mid]['icon'],
                ];
            }
        }

        if (empty($toBuy)) {
            return ['complete' => true, 'dcs' => [], 'total_cost' => 0];
        }

        // 3. Data centers da mesma localização física do DC do loadout
        $dcInfo = self::getDcInfo($loadout->server);
        $dcs    = $dcInfo['dcs'];

        if (empty($dcs)) {
            return ['complete' => false, 'dcs' => [], 'total_cost' => 0,
                    'error' => "Data center not recognised: {$loadout->server}"];
        }

        // 4. Buscar preços de todos os DCs (paralelo + cache)
        $ids      = array_keys($toBuy);
        $dcPrices = $this->fetchAllDcPrices($ids, $dcs);

        // 5. Para cada matéria, encontrar o DC mais barato
        $shoppingByDc = [];
        $totalCost    = 0;

        foreach ($toBuy as $mid => $info) {
            $cheapestDc       = null;
            $cheapestMinPrice = null;
            $cheapestPurchase = null;

            foreach ($dcPrices as $dc => $prices) {
                $minPrice = $prices[$mid]['minPrice'] ?? null;
                if ($minPrice === null) continue;

                // Simula a compra real consumindo listings em ordem de preço
                $purchase = $this->simulatePurchase($prices[$mid]['listings'] ?? [], $info['qty']);

                if ($cheapestDc === null || $purchase['total_cost'] < $cheapestPurchase['total_cost']) {
                    $cheapestDc       = $dc;
                    $cheapestMinPrice = $minPrice;
                    $cheapestPurchase = $purchase;
                }
            }

            if ($cheapestDc !== null) {
                if (!isset($shoppingByDc[$cheapestDc])) {
                    $shoppingByDc[$cheapestDc] = ['items' => [], 'dc_total' => 0];
                }
                $itemTotal = $cheapestPurchase['total_cost'];
                $worlds    = $cheapestPurchase['worlds'];
                $shoppingByDc[$cheapestDc]['items'][] = [
                    'materia_id'   => $mid,
                    'materia_name' => $info['name'],
                    'materia_icon' => $info['icon'],
                    'qty'          => $info['qty'],
                    'unit_price'   => $cheapestMinPrice,
                    'world_name'   => count($worlds) === 1 ? $worlds[0] : (implode(', ', $worlds) ?: null),
                    'multi_world'  => $cheapestPurchase['multi_world'],
                    'incomplete'   => $cheapestPurchase['incomplete'],
                    'total'        => $itemTotal,
                ];
                $shoppingByDc[$cheapestDc]['dc_total'] += $itemTotal;
                $totalCost += $itemTotal;
            }
        }

        foreach ($shoppingByDc as &$dc) {
            $dc['dc_total'] = (int) round($dc['dc_total']);
        }

        return [
            'complete'   => false,
            'dcs'        => $shoppingByDc,
            'total_cost' => (int) round($totalCost),
            'region'     => $loadout->server,
        ];
    }

    /**
     * Simula a compra de $qty unidades consumindo listings em ordem de preço.
     * Retorna o custo real, mundos envolvidos e se houve falta de estoque.
     */
    protected function simulatePurchase(array $listings, int $qty): array
    {
        $remaining = $qty;
        $totalCost = 0;
        $worlds    = [];

        foreach ($listings as $l) {
            if ($remaining <= 0) break;
            $take       = min($remaining, (int) ($l['quantity'] ?? 1));
            $totalCost += $take * (int) ($l['pricePerUnit'] ?? 0);
            $remaining -= $take;
            $world = $l['worldName'] ?? null;
            if ($world && !in_array($world, $worlds)) {
                $worlds[] = $world;
            }
        }

        // Estoque insuficiente: estima o restante pelo preço da última listing
        if ($remaining > 0 && !empty($listings)) {
            $lastPrice  = (int) (end($listings)['pricePerUnit'] ?? 0);
            $totalCost += $remaining * $lastPrice;
        }

        return [
            'total_cost'  => $totalCost,
            'worlds'      => $worlds,
            'multi_world' => count($worlds) > 1,
            'incomplete'  => $remaining > 0,
        ];
    }

    /**
     * Busca preços de uma lista de IDs em múltiplos DCs em paralelo.
     * Armazena as listings ordenadas por preço para simulação de compra real.
     * Cache de 10 min por DC.
     */
    protected function fetchAllDcPrices(array $ids, array $dcs): array
    {
        sort($ids);
        $idsStr = implode(',', $ids);

        $dcPrices    = [];
        $uncachedDcs = [];

        foreach ($dcs as $dc) {
            $cached = Cache::get("universalis_dc_{$dc}_{$idsStr}");
            if ($cached !== null) {
                $dcPrices[$dc] = $cached;
            } else {
                $uncachedDcs[] = $dc;
            }
        }

        if (!empty($uncachedDcs)) {
            try {
                $responses = Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($uncachedDcs, $idsStr) {
                    foreach ($uncachedDcs as $dc) {
                        $pool->as($dc)->timeout(12)->get("https://universalis.app/api/v2/{$dc}/{$idsStr}");
                    }
                });

                foreach ($uncachedDcs as $dc) {
                    $prices   = [];
                    $response = $responses[$dc] ?? null;

                    if ($response instanceof \Illuminate\Http\Client\Response && $response->successful()) {
                        $data = $response->json();

                        $parseItem = function (array $itemData) {
                            $listings = collect($itemData['listings'] ?? [])
                                ->sortBy('pricePerUnit')
                                ->values()
                                ->toArray();
                            $cheapest = $listings[0] ?? null;
                            return [
                                'minPrice'  => $itemData['minPrice'] ?? null,
                                'worldName' => $cheapest['worldName'] ?? null,
                                'listings'  => $listings,
                            ];
                        };

                        if (isset($data['items'])) {
                            foreach ($data['items'] as $itemId => $itemData) {
                                $prices[(int) $itemId] = $parseItem($itemData);
                            }
                        } elseif (isset($data['itemID'])) {
                            $prices[(int) $data['itemID']] = $parseItem($data);
                        }
                    }

                    Cache::put("universalis_dc_{$dc}_{$idsStr}", $prices, now()->addMinutes(10));
                    $dcPrices[$dc] = $prices;
                }
            } catch (\Exception $e) {
                Log::error("LoadoutService: DC pool fetch failed: " . $e->getMessage());
            }
        }

        return $dcPrices;
    }

    /**
     * Busca preços mínimos de mercado no Universalis para uma lista arbitrária de IDs.
     * Cache de 10 minutos.
     */
    protected function getMarketPrices(array $ids, string $server): array
    {
        sort($ids);
        $idsStr   = implode(',', $ids);
        $cacheKey = "universalis_prices_{$server}_{$idsStr}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($server, $idsStr) {
            $prices = [];

            try {
                $response = Http::timeout(10)->get("https://universalis.app/api/v2/{$server}/{$idsStr}");

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['items'])) {
                        // Multi-item response
                        foreach ($data['items'] as $itemId => $itemData) {
                            $prices[$itemId] = [
                                'minPrice' => $itemData['minPrice'] ?? null,
                            ];
                        }
                    } elseif (isset($data['itemID'])) {
                        // Single-item response
                        $prices[$data['itemID']] = [
                            'minPrice' => $data['minPrice'] ?? null,
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error("LoadoutService: Universalis fetch failed: " . $e->getMessage());
            }

            return $prices;
        });
    }
}
