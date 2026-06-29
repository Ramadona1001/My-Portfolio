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
            'view admin panel',
            'manage users',
            'manage content',
            'manage settings',
            'manage seo',
            'manage messages',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $superAdmin = Role::findOrCreate('super_admin');
        $superAdmin->syncPermissions($permissions);

        $editor = Role::findOrCreate('editor');
        $editor->syncPermissions(['view admin panel', 'manage content', 'manage messages']);
    }
}
