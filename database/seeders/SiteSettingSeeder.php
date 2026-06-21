<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'My Car Rental',
                'tagline' => 'Best Car Rental Service',
                'contact_email' => 'contact@example.com',
                'contact_phone' => '+1234567890',
                'footer_text' => '© 2026 My Car Rental. All rights reserved.',
            ]
        );
    }
}
