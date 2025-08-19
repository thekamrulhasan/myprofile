<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PersonalInformation;
use Illuminate\Http\Request;

class PersonalInformationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personalInformation = PersonalInformation::first();
        return view('admin.personal-information.index', compact('personalInformation'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'about_me' => 'required|string',
        ]);

        PersonalInformation::create($request->all());

        return redirect()->route('admin.personal-information.index')->with('success', 'Personal Information created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PersonalInformation $personalInformation)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'about_me' => 'required|string',
        ]);

        $personalInformation->update($request->all());

        return redirect()->route('admin.personal-information.index')->with('success', 'Personal Information updated successfully.');
    }
}