<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\ChurchSeeder;
use Database\Seeders\MemberSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ChurchSeeder::class,
            MemberSeeder::class,
            UserSeeder::class,
        ]);
    }
}
