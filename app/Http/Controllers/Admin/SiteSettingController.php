<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SiteSettingRequest;

class SiteSettingController extends Controller
{
    public function index()
    {
        $siteSetting = SiteSetting::first();
        return view('site-settings.index', compact('siteSetting'));
    }

    public function update(SiteSettingRequest $request)
    {
        $siteSetting = SiteSetting::first();
        $validatedData = $request->validated();

        if ($request->hasFile('logo')) {
            if ($siteSetting && $siteSetting->logo) {
                Storage::disk('public')->delete($siteSetting->logo);
            }
            $validatedData['logo'] = $request->file('logo')->store('site-settings', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($siteSetting && $siteSetting->favicon) {
                Storage::disk('public')->delete($siteSetting->favicon);
            }
            $validatedData['favicon'] = $request->file('favicon')->store('site-settings', 'public');
        }

        if ($request->hasFile('footer_logo')) {
            if ($siteSetting && $siteSetting->footer_logo) {
                Storage::disk('public')->delete($siteSetting->footer_logo);
            }
            $validatedData['footer_logo'] = $request->file('footer_logo')->store('site-settings', 'public');
        }

        if ($siteSetting) {
            $siteSetting->update($validatedData);
        } else {
            SiteSetting::create($validatedData);
        }

        return redirect()->route('admin.site-settings.index')->with('success', 'Site settings updated successfully');
    }
}
