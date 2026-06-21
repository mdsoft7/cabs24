<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Http\Requests\SliderFormRequest;



class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->get();
        return view('sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('sliders.create');
    }

    public function store(SliderFormRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['status'] = $request->has('status') ? 1 : 0;
        
        // Handle cropped image (base64) or regular file upload
        if ($request->filled('cropped_image')) {
            // Handle base64 cropped image
            $imageData = $request->input('cropped_image');
            $image = str_replace('data:image/jpeg;base64,', '', $imageData);
            $image = str_replace(' ', '+', $image);
            $imageName = 'slider_' . time() . '_' . uniqid() . '.jpg';
            
            Storage::disk('public')->put('sliders/' . $imageName, base64_decode($image));
            $validatedData['image'] = 'sliders/' . $imageName;
        } elseif ($request->hasFile('image')) {
            // Handle regular file upload (if user didn't crop)
            $imagePath = $request->file('image')->store('sliders', 'public');
            $validatedData['image'] = $imagePath;
        }

        // Save slider data to the database
        Slider::create($validatedData);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('sliders.edit', compact('slider'));
    }

    public function update(SliderFormRequest $request, Slider $slider)
    {
        $validatedData = $request->validated();
        $validatedData['status'] = $request->has('status') ? 1 : 0;

        // Handle cropped image (base64) or regular file upload
        if ($request->filled('cropped_image')) {
            // Delete old image
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            
            // Handle base64 cropped image
            $imageData = $request->input('cropped_image');
            $image = str_replace('data:image/jpeg;base64,', '', $imageData);
            $image = str_replace(' ', '+', $image);
            $imageName = 'slider_' . time() . '_' . uniqid() . '.jpg';
            
            Storage::disk('public')->put('sliders/' . $imageName, base64_decode($image));
            $validatedData['image'] = 'sliders/' . $imageName;
        } elseif ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            
            // Handle regular file upload
            $validatedData['image'] = $request->file('image')->store('sliders', 'public');
        }

        $slider->update($validatedData);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Slider updated successfully');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Slider deleted successfully');
    }
}
