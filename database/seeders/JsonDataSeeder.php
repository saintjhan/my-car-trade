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

        // Clear existing rows children-first so re-running `db:seed` doesn't
        // duplicate/conflict. Plain delete() (not truncate) so this works
        // the same on MySQL, Postgres, and SQLite without touching any
        // driver-specific FK pragma.
        foreach (array_reverse($tables) as $table) {
            DB::table($table)->delete();
        }

        foreach ($tables as $table) {
            if (empty($data[$table])) {
                continue;
            }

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
            // Rows above were inserted with explicit `id` values from the
            // exported JSON. Postgres doesn't auto-advance a table's identity
            // sequence when you insert an explicit id (MySQL does), so without
            // this, the next real INSERT (e.g. a user registering) would try to
            // reuse an id the seeder already took and fail with a unique
            // violation on the primary key.
            if (DB::getDriverName() === 'pgsql') {
                foreach ($tables as $table) {
                    // car_features uses car_id as its primary key (not an
                    // auto-increment id), so it has no sequence to reset.
                    if ($table === 'car_features') {
                        continue;
                    }

                    DB::statement(
                        "SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM {$table}), 1))"
                    );
                }
            }
        }
    }
}