<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:20',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            
            // Footer
            'footer_text' => 'nullable|string',
            'footer_bg_color' => 'nullable|string|max:20',
            
            // Contact
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_address' => 'nullable|string',
            
            // Social Media
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            
            // SEO
            'google_analytics_id' => 'nullable|string|max:50',
            'google_tag_manager_id' => 'nullable|string|max:50',
            
            // Business
            'business_hours' => 'nullable|string',
        ];

        if ($this->isMethod('post') || $this->isMethod('put') || $this->isMethod('patch')) {
            $rules['logo'] = 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120';
            $rules['favicon'] = 'nullable|file|mimes:jpeg,png,jpg,gif,svg,ico,webp|max:2048';
            $rules['footer_logo'] = 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120';
        }

        return $rules;
    }
}
