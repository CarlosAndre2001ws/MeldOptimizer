<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = config('materia.types');

        foreach ($types as $type => $ids) {
            foreach ($ids as $index => $id) {
                $tier = $index + 1; // Array is 0-indexed, tiers start at 1

                $response = \Illuminate\Support\Facades\Http::timeout(5)->get("https://xivapi.com/item/{$id}");
                
                $name = "Materia (ID: $id)";
                $icon = null;

                if ($response->successful()) {
                    $data = $response->json();
                    $name = $data['Name'] ?? $name;
                    $icon = isset($data['IconHD']) ? "https://xivapi.com" . $data['IconHD'] : null;
                }

                \App\Models\Materia::updateOrCreate(
                    ['id' => $id],
                    [
                        'name' => $name,
                        'icon' => $icon,
                        'type' => $type,
                        'tier' => $tier,
                    ]
                );

                // Be polite to XIVAPI rate limits (20 req / sec)
                usleep(100000); // 100ms
            }
        }
    }
}
