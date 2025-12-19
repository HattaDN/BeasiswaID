<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class MyScholarshipController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $registrations = Registration::with(['scholarship', 'verification'])
            ->where('user_id', $user->user_id)
            ->get();

        return view('myscholarships.index', compact('registrations'));
    }
}
