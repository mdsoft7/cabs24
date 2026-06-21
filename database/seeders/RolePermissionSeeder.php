<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First delete old unused roles to clean up if needed (optional)
        Role::whereIn('name', ['manager', 'employee'])->delete();

        $roles = ['admin', 'traveller', 'driver'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $permissions = ['manage_users', 'manage_cars', 'manage_drivers', 'manage_bookings', 'manage_content'];
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->permissions()->sync(Permission::all());
        }

        $driverRole = Role::where('name', 'driver')->first();
        if ($driverRole) {
            $driverRole->permissions()->sync([]);
        }

        $travellerRole = Role::where('name', 'traveller')->first();
        if ($travellerRole) {
            $travellerRole->permissions()->sync([]);
        }
    }
}
