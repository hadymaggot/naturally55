<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        if (app()->isProduction()) {
            return;
        }

        $this->call([
            DefaultUserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            FeedbackSeeder::class,
            ReviewSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
