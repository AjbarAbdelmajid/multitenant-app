<?php

namespace Database\Seeders;

use App\Models\Tenant;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Tenant::truncate();

        Tenant::create(['name' => 'Tenant One', 'domain' => 'tenant1.test']);
        Tenant::create(['name' => 'Tenant Two', 'domain' => 'tenant2.test']);
    }
}
