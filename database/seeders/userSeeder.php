<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Driver;
use App\Models\Traveller;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole     = Role::where('name', 'admin')->first();
        $travellerRole = Role::where('name', 'traveller')->first();
        $driverRole    = Role::where('name', 'driver')->first();

        // 1. Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );
        $admin->roles()->sync([$adminRole->id]);
        
        // Attach all modules to the admin explicitly
        $allModules = \App\Models\Module::pluck('id')->toArray();
        $admin->modules()->sync($allModules);


        // 2. Demo Driver
        $demoDriverUser = User::firstOrCreate(
            ['email' => 'driver@example.com'],
            [
                'name' => 'Demo Driver',
                'password' => Hash::make('password'),
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );
        if ($driverRole) {
            $demoDriverUser->roles()->sync([$driverRole->id]);
        }
        Driver::firstOrCreate(
            ['user_id' => $demoDriverUser->id],
            [
                'phone' => '9876543210',
                'license_number' => 'DL-123456789',
                'status' => 'approved',
                'city' => 'Delhi'
            ]
        );

        // 3. Demo Traveller
        $demoTravellerUser = User::firstOrCreate(
            ['email' => 'traveller@example.com'],
            [
                'name' => 'Demo Traveller',
                'password' => Hash::make('password'),
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );
        if ($travellerRole) {
            $demoTravellerUser->roles()->sync([$travellerRole->id]);
        }
        Traveller::firstOrCreate(
            ['user_id' => $demoTravellerUser->id],
            [
                'phone' => '1234567890',
                'city' => 'Mumbai'
            ]
        );
    }
}
