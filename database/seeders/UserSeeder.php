<?php

namespace Database\Seeders;

// Library
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;


// Models
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::whereIn('name', ['admin_panel', 'distributor', 'umkm'])
            ->pluck('uuid', 'name')
            ->toArray();

        $users = [
            [
                'type' => 'Admin Panel',
                'name' => 'Admin Panel',
                'email' => 'admin@bikinusaha.id',
                'phone' => '088219612668',
                'password' => Hash::make('admin123'),
                'role' => 'admin_panel',
            ],
            [
                'type' => 'Distributor',
                'name' => 'Distributor',
                'email' => 'distributor@bikinusaha.id',
                'phone' => '089516116283',
                'password' => Hash::make('admin123'),
                'role' => 'distributor',
            ],
            [
                'type' => 'UMKM',
                'name' => 'UMKM',
                'email' => 'umkm@bikinusaha.com',
                'phone' => '089516116281',
                'password' => Hash::make('employee123'),
                'role' => 'umkm',
            ]
        ];

        foreach ($users as $user) {
            if (!User::where('email', $user['email'])->exists()) {
                $createdUser = User::create([
                    'type' => $user['type'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone'],
                    'password' => $user['password'],
                    'role_id' => $roles[$user['role']],
                ]);

                $createdUser->assignRole($user['role']);
            }
        }
    }
}
