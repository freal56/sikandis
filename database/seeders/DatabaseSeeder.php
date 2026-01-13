<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $adminRole = Role::firstOrCreate(['nama_role' => 'admin']);
        $operatorRole = Role::firstOrCreate(['nama_role' => 'operator']);

        $admin = User::updateOrCreate(
            ['email' => 'admin123@example.com'],
            [
                'name' => 'admin123',
                'password' => Hash::make('123'),
            ]
        );

        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        $operator = User::updateOrCreate(
            ['email' => 'operator123@example.com'],
            [
                'name' => 'operator123',
                'password' => Hash::make('123'),
            ]
        );

        $operator->roles()->syncWithoutDetaching([$operatorRole->id]);
    }
}
