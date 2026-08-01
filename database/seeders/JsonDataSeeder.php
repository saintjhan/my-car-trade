<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class JsonDataSeeder extends Seeder
{
    /**
     * Path to the exported data file.
     */
    protected string $dataPath;

    public function __construct()
    {
        $this->dataPath = database_path('seeders/data/car_trade_seed_data.json');
    }

    /**
     * Seed the application's database with the real exported car_trade data.
     */
    public function run(): void
    {
        $data = json_decode(file_get_contents($this->dataPath), true);

        // Tables in FK-safe order: parents before children.
        $tables = [
            'car_types',
            'fuel_types',
            'states',
            'cities',
            'makers',
            'models',
            'users',
            'cars',
            'car_features',
            'car_images',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tables as $table) {
            if (empty($data[$table])) {
                continue;
            }

            // Clear existing rows so re-running `db:seed` doesn't duplicate/conflict.
            DB::table($table)->truncate();

            $rows = $data[$table];

            if ($table === 'users') {
                $rows = array_map(function ($row) {
                    $row['email_verified_at'] = now();
                    // Original hashes came from a demo DB - reset to a known
                    // default so anyone seeding this can actually log in.
                    $row['password'] = Hash::make('password');
                    $row['remember_token'] = Str::random(10);
                    $row['created_at'] = now();
                    $row['updated_at'] = now();

                    return $row;
                }, $rows);
            } elseif ($table === 'cars') {
                $rows = array_map(function ($row) {
                    $row['published_at'] = now();
                    $row['created_at'] = now();
                    $row['updated_at'] = now();

                    return $row;
                }, $rows);
            }

            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}