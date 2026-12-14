<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            ['name' => 'Admin Utama', 'password' => bcrypt('password')]
        );
        $admin->syncRoles($adminRole);

        foreach (['Elektronik', 'Furniture', 'Perlengkapan Lab'] as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }
    }
}
