<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\User;

class PendingController extends Controller
{
    public function index()
    {
        return view('pending.index');
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $registrations = Registration::with('scholarship')
            ->where('user_id', $user->user_id)
            ->get();

        return view('pending.index', compact('registrations', 'user'));
    }
}
