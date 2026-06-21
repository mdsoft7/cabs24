<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactMessageController extends Controller
{
    public function index()
    {
        return view('admin.contact_messages.index');
    }

    public function show($id)
    {
        return view('admin.contact_messages.show', compact('id'));
    }

    public function destroy($id)
    {
        // Logic for deleting contact messages
    }
}