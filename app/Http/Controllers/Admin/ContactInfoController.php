<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use App\Http\Requests\ContactInfoRequest;

class ContactInfoController extends Controller
{
    public function index()
    {
        $contactInfos = ContactInfo::latest()->get();
        return view('contact-infos.index', compact('contactInfos'));
    }

    public function create()
    {
        return view('contact-infos.create');
    }

    public function store(ContactInfoRequest $request)
    {
        ContactInfo::create($request->validated());
        return redirect()->route('admin.contact-infos.index')->with('success', 'Contact info created successfully.');
    }

    public function edit(ContactInfo $contactInfo)
    {
        return view('contact-infos.edit', compact('contactInfo'));
    }

    public function update(ContactInfoRequest $request, ContactInfo $contactInfo)
    {
        $contactInfo->update($request->validated());
        return redirect()->route('admin.contact-infos.index')->with('success', 'Contact info updated successfully');
    }

    public function destroy(ContactInfo $contactInfo)
    {
        $contactInfo->delete();
        return redirect()->route('admin.contact-infos.index')->with('success', 'Contact info deleted successfully');
    }
}