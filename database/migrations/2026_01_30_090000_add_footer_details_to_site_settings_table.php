<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Footer Section
            $table->text('footer_text')->nullable()->after('meta_description');
            $table->string('footer_logo')->nullable()->after('footer_text');
            $table->string('footer_bg_color', 20)->nullable()->after('footer_logo');
            
            // Contact Information
            $table->string('contact_email')->nullable()->after('footer_bg_color');
            $table->string('contact_phone')->nullable()->after('contact_email');
            $table->text('contact_address')->nullable()->after('contact_phone');
            
            // Social Media Links
            $table->string('facebook_url')->nullable()->after('contact_address');
            $table->string('twitter_url')->nullable()->after('facebook_url');
            $table->string('instagram_url')->nullable()->after('twitter_url');
            $table->string('linkedin_url')->nullable()->after('instagram_url');
            $table->string('youtube_url')->nullable()->after('linkedin_url');
            
            // Additional SEO
            $table->text('meta_keywords')->nullable()->after('youtube_url');
            $table->string('google_analytics_id')->nullable()->after('meta_keywords');
            $table->string('google_tag_manager_id')->nullable()->after('google_analytics_id');
            
            // Business Information
            $table->text('business_hours')->nullable()->after('google_tag_manager_id');
            $table->string('tagline')->nullable()->after('business_hours');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_text',
                'footer_logo',
                'footer_bg_color',
                'contact_email',
                'contact_phone',
                'contact_address',
                'facebook_url',
                'twitter_url',
                'instagram_url',
                'linkedin_url',
                'youtube_url',
                'meta_keywords',
                'google_analytics_id',
                'google_tag_manager_id',
                'business_hours',
                'tagline',
            ]);
        });
    }
};
