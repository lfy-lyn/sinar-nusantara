<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $operatorRole = Role::where('name', 'operator')->first();

        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sinarnusantara.test',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        User::create([
            'name' => 'Operator Gudang',
            'email' => 'operator@sinarnusantara.test',
            'password' => Hash::make('password'),
            'role_id' => $operatorRole->id,
        ]);
    }
}
