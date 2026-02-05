<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Company;

class CompanyController extends Controller
{
    // Show company registration form
    public function create()
    {
        return view('company.create'); // make resources/views/company/create.blade.php
    }

    // Handle registration form submission
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:255|unique:companies',
            'email' => 'nullable|email|max:255|unique:companies,email',
        ]);

        $company = Company::create([
            'name' => $request->name,
            'registration_number' => $request->registration_number,
            'email' => $request->email,
            'business_type' => $request->business_type,
            'address' => $request->address,
            
        ]);

        // only this line section auth only
        // attach current user as admin
        if (Auth::check()) {
        $company->users()->attach(Auth::id(), ['role' => 'admin']);
        }


        return redirect()->route('company.dashboard', $company->id)
                         ->with('success', 'Company registered successfully!');
    }
}
