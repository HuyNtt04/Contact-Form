<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|numeric|digits_between:10,11',
            'subject' => 'required|string',
            'message' => 'required|string|min:10',
        ]);

        \App\Models\Contact::create($validated);

        return back()->with('success', 'Message sent successfully!');
    }
}
