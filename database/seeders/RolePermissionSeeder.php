<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Permission;
use Spatie\Permission\Models\Permission as ModelsPermission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        ModelsPermission::create(['name' => 'Menu-Index']);
        ModelsPermission::create(['name' => 'Menu-Create']);
        ModelsPermission::create(['name' => 'Menu-Edit']);
        ModelsPermission::create(['name' => 'Menu-Delete']);

        ModelsPermission::create(['name' => 'Role-Index']);
        ModelsPermission::create(['name' => 'Role-Create']);
        ModelsPermission::create(['name' => 'Role-Edit']);
        ModelsPermission::create(['name' => 'Role-Delete']);

        ModelsPermission::create(['name' => 'User-Index']);
        ModelsPermission::create(['name' => 'User-Create']);
        ModelsPermission::create(['name' => 'User-Edit']);
        ModelsPermission::create(['name' => 'User-Delete']);

        Role::create(['name' => 'Admin'])->givePermissionTo([
            'Menu-Index',
            'Menu-Create',
            'Menu-Edit',
            'Menu-Delete',
            'Role-Index',
            'Role-Create',
            'Role-Edit',
            'Role-Delete',
            'User-Index',
            'User-Create',
            'User-Edit',
            'User-Delete',
        ]);

        Role::create(['name' => 'User'])->givePermissionTo([
            'Menu-Index',
            'Menu-Create',
            'Menu-Edit',
            'Menu-Delete',
            'Role-Index',
            'Role-Create',
            'Role-Edit',
            'Role-Delete',
            'User-Index',
            'User-Create',
            'User-Edit',
            'User-Delete',
        ]);

        

    }
}
