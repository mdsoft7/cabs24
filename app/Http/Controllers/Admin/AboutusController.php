<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Http\Requests\AboutusFormRequest;



class AboutUsController extends Controller
{
    public function index()
    {
        $abouts = AboutUs::latest()->get();
        return view('aboutus.index', compact('abouts'));
    }

    public function create()
    {
        return view('aboutus.create');
    }

    public function store(AboutusFormRequest $request)
    {

   // dd($request->all());
        $validatedData = $request->validated();
        
        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('abouts', 'public');
            $validatedData['image'] = $imagePath;
        }

        // Save slider data to the database
        AboutUs::create($validatedData);

        return redirect()->route('admin.abouts.index')->with('success', 'About Us created successfully.');
    }

    public function edit(AboutUs $aboutUs)
    {
        return view('aboutus.edit', compact('aboutUs'));
    }

    public function update(AboutusFormRequest $request, AboutUs $aboutUs)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            if ($aboutUs->image) {
                Storage::disk('public')->delete($aboutUs->image);
            }

            $validatedData['image'] = $request->file('image')->store('abouts', 'public');
        }

        $aboutUs->update($validatedData);

        return redirect()->route('admin.about-us.index')
            ->with('success', 'about updated successfully');
    }

    public function destroy(AboutUs $aboutUs)
    {
        if ($aboutUs->image) {
            Storage::disk('public')->delete($aboutUs->image);
        }

        $aboutUs->delete();

        return redirect()->route('admin.aboutus.index')
            ->with('success', 'about deleted successfully');
    }
}
