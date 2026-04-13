<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        $types = config('materia.types');

        // Build a flat map: id → [type, tier]
        // Skip the synthetic 'all-1' key — it's just a convenience alias
        $allMateria = [];
        foreach ($types as $typeKey => $ids) {
            if ($typeKey === 'all-1') continue;

            foreach ($ids as $index => $id) {
                $allMateria[$id] = [
                    'type' => $typeKey,
                    'tier' => $index + 1,
                ];
            }
        }

        $ids = array_keys($allMateria);
        $this->command->info("Fetching " . count($ids) . " materia from XIVAPI...");

        // Bulk fetch in chunks of 100 (XIVAPI limit)
        $itemData = [];
        foreach (array_chunk($ids, 100) as $chunk) {
            $idsStr  = implode(',', $chunk);
            $response = Http::timeout(15)->get("https://xivapi.com/item?ids={$idsStr}&columns=ID,Name,Icon");

            if ($response->successful()) {
                foreach ($response->json('Results', []) as $item) {
                    $itemData[$item['ID']] = [
                        'name' => $item['Name'],
                        'icon' => 'https://xivapi.com' . $item['Icon'],
                    ];
                }
            } else {
                Log::warning("MateriaSeeder: XIVAPI returned " . $response->status() . " for chunk");
            }

            usleep(300_000); // 300ms between chunks to be polite
        }

        // Upsert into DB
        $inserted = 0;
        foreach ($allMateria as $id => $meta) {
            Materia::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $itemData[$id]['name'] ?? "Materia (ID: {$id})",
                    'icon' => $itemData[$id]['icon'] ?? null,
                    'type' => $meta['type'],
                    'tier' => $meta['tier'],
                ]
            );
            $inserted++;
        }

        $this->command->info("Done — {$inserted} materia upserted.");
    }
}
