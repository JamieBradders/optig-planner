<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Fill a development database, with `php artisan migrate:fresh --seed`.
     */
    public function run(): void
    {
        $this->call(TaylorFamilySeeder::class);
    }
}
