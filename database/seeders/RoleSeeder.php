<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage users',
            'manage alumni',
            'manage tracer study',
            'manage legalisir',
            'manage news',
            'read dashboard',
            'read reports',
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $operator = Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'manage alumni',
            'manage tracer study',
            'manage legalisir',
            'manage news',
        ]);

        $kepala = Role::firstOrCreate(['name' => 'Kepala Sekolah', 'guard_name' => 'web']);
        $kepala->syncPermissions([
            'read dashboard',
            'read reports',
        ]);

        $alumni = Role::firstOrCreate(['name' => 'Alumni', 'guard_name' => 'web']);
        $alumni->syncPermissions([
            'manage own profile',
            'fill tracer study',
            'submit legalisir request',
        ]);
    }
}
