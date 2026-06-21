<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'primary_color',
        'meta_title',
        'meta_description',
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
    ];
}
