<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Display a listing of pending registrations for verification.
     */
    public function index()
    {
        $registrations = Registration::with(['user', 'scholarship'])
            ->where('status', 'pending')
            ->get();
        return view('staff.verifications', compact('registrations'));
    }

    /**
     * Show the form for verifying a specific registration.
     */
    public function show($id)
    {
        $registration = Registration::with(['user', 'scholarship'])->findOrFail($id);
        return view('staff.verify', compact('registration'));
    }

    /**
     * Update the verification status of a registration.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'note' => 'nullable|string|max:500',
        ]);

        $registration = Registration::findOrFail($id);

        // Update registration status
        $registration->update(['status' => $request->status]);

        // Create verification record
        Verification::create([
            'registration_id' => $id,
            'verified_by' => Auth::id(),
            'note' => $request->note,
            'verification_status' => $request->status,
            'verified_at' => now(),
        ]);

        return redirect()->route('staff.verifications.index')->with('success', 'Verification updated successfully.');
    }
}
