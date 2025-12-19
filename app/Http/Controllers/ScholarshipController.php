<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipController extends Controller
{
    /**
     * Display a listing of active scholarships.
     */
    public function index()
    {
        $scholarships = Scholarship::active()->get();
        return view('scholarships.index', compact('scholarships'));
    }

    /**
     * Show the registration form for a specific scholarship.
     */
    public function showRegistrationForm(Scholarship $scholarship)
    {
        return view('scholarships.register', compact('scholarship'));
    }

    /**
     * Display a listing of all scholarships for admin.
     */
    public function adminIndex()
    {
        $scholarships = Scholarship::with('creator')->get();
        return view('admin.scholarships.index', compact('scholarships'));
    }

    /**
     * Show the form for creating a new scholarship.
     */
    public function create()
    {
        return view('admin.scholarships.create');
    }

    /**
     * Store a newly created scholarship in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'scholarship_name' => 'required|string|max:255',
            'description' => 'required|string',
            'quota' => 'required|integer|min:1',
            'deadline' => 'required|date|after:today',
        ]);

        Scholarship::create([
            'scholarship_name' => $request->scholarship_name,
            'description' => $request->description,
            'quota' => $request->quota,
            'deadline' => $request->deadline,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship created successfully.');
    }

    /**
     * Display the specified scholarship.
     */
    public function show(Scholarship $scholarship)
    {
        $scholarship->load(['creator', 'registrations.user']);
        return view('admin.scholarships.show', compact('scholarship'));
    }

    /**
     * Show the form for editing the specified scholarship.
     */
    public function edit(Scholarship $scholarship)
    {
        return view('admin.scholarships.edit', compact('scholarship'));
    }

    /**
     * Update the specified scholarship in storage.
     */
    public function update(Request $request, Scholarship $scholarship)
    {
        $request->validate([
            'scholarship_name' => 'required|string|max:255',
            'description' => 'required|string',
            'quota' => 'required|integer|min:1',
            'deadline' => 'required|date',
        ]);

        $scholarship->update($request->only(['scholarship_name', 'description', 'quota', 'deadline']));

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship updated successfully.');
    }

    /**
     * Remove the specified scholarship from storage.
     */
    public function destroy(Scholarship $scholarship)
    {
        $scholarship->delete();
        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship deleted successfully.');
    }
}
