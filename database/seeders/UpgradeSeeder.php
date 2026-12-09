<?php

namespace Database\Seeders;

use App\Models\Upgrade;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpgradeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = collect(file(database_path('data/upgrades.csv'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
            ->map(fn ($line) => array_map('trim', str_getcsv($line)));

        $header = $rows->shift();
        $rows = $rows->map(fn ($r) => array_combine($header, $r));

        DB::transaction(function () use ($rows) {

            foreach ($rows as $row) {
                $upgrade = Upgrade::create([
                    'name'      => $row['name'],
                    'min_level' => $row['min_level'] !== '' ? (int) $row['min_level'] : null,
                    'max_stack' => (int) $row['max_stack'],
                ]);

                $upgrade->syncPrices([
                    'casual'   => str_replace('|', ',', $row['casual']),
                    'standard' => str_replace('|', ',', $row['standard']),
                    'extreme'  => str_replace('|', ',', $row['extreme']),
                ]);
            }


            foreach ($rows->where('prerequisite', '!=', '') as $row) {
                Upgrade::where('name', $row['name'])->update([
                    'prerequisite_id' => Upgrade::where('name', $row['prerequisite'])->value('id'),
                ]);
            }
        });
    }
}