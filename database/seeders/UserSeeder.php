<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Operator Satu',
                'email' => 'operator@alumni.test',
                'role' => 'Operator',
            ],
            [
                'name' => 'Kepala Sekolah',
                'email' => 'kepala@alumni.test',
                'role' => 'Kepala Sekolah',
            ],
            [
                'name' => 'Alumni Satu',
                'email' => 'alumni@alumni.test',
                'role' => 'Alumni',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    ...$data,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $roleModel = Role::where('name', $role)->first();
            if ($roleModel && ! $user->hasRole($role)) {
                $user->assignRole($role);
            }
        }
    }
}
