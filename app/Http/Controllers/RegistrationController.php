<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Store a newly created registration in storage.
     */
    public function store(Request $request, $scholarshipId)
    {
        $request->validate([
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $scholarship = Scholarship::findOrFail($scholarshipId);

        // Check if user already registered for this scholarship
        $existingRegistration = Registration::where('user_id', Auth::id())
            ->where('scholarship_id', $scholarshipId)
            ->first();

        if ($existingRegistration) {
            return redirect()->back()->with('error', 'You have already registered for this scholarship.');
        }

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
        }

        Registration::create([
            'user_id' => Auth::id(),
            'scholarship_id' => $scholarshipId,
            'applied_at' => now(),
            'status' => 'pending',
            'document' => $documentPath,
        ]);

        return redirect()->route('scholarships.index')->with('success', 'Registration submitted successfully.');
    }

    /**
     * Display the confirmed registrations for the authenticated user.
     */
    public function confirmed()
    {
        $confirmedRegistrations = Registration::where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->with('scholarship')
            ->get();

        return view('registrations.confirmed', compact('confirmedRegistrations'));
    }
}
