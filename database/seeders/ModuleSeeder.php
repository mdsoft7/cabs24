<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            // CMS
            ['name' => 'Sliders', 'slug' => 'sliders', 'icon' => 'ri-slideshow-3-line', 'route_name' => 'admin.sliders.index', 'category' => 'CMS'],
            ['name' => 'About Us', 'slug' => 'about-us', 'icon' => 'ri-information-line', 'route_name' => 'admin.about-us.index', 'category' => 'CMS'],
            ['name' => 'Services', 'slug' => 'services', 'icon' => 'ri-service-line', 'route_name' => 'admin.services.index', 'category' => 'CMS'],
            ['name' => 'Pages', 'slug' => 'pages', 'icon' => 'ri-file-text-line', 'route_name' => 'admin.pages.index', 'category' => 'CMS'],
            
            // Portfolio
           
          
            // Contact & Social
            ['name' => 'Contact Info', 'slug' => 'contact-infos', 'icon' => 'ri-contacts-book-line', 'route_name' => 'admin.contact-infos.index', 'category' => 'Contact & Social'],
            ['name' => 'Contact Messages', 'slug' => 'contact-messages', 'icon' => 'ri-mail-line', 'route_name' => 'admin.contact-messages.index', 'category' => 'Contact & Social'],
            ['name' => 'Social Links', 'slug' => 'social-links', 'icon' => 'ri-share-line', 'route_name' => 'admin.social-links.index', 'category' => 'Contact & Social'],
            
            // Settings
            ['name' => 'Site Settings', 'slug' => 'site-settings', 'icon' => 'ri-settings-3-line', 'route_name' => 'admin.site-settings.index', 'category' => 'Settings'],

          
        ];

        foreach ($modules as $module) {
            \App\Models\Module::updateOrCreate(['slug' => $module['slug']], $module);
        }
    }
}
