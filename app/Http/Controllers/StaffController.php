<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffExport;

class StaffController extends Controller
{
    /**
     * Display a listing of staff members.
     */
    public function index(Request $request)
    {
        if ($request->has('trashed') && $request->trashed == 1) {
            $staff = User::staff()->onlyTrashed()->get();
            $trashedStaff = collect(); // Empty collection for trashed view
            $isTrashedView = true;
        } else {
            $staff = User::staff()->get();
            $trashedStaff = User::staff()->onlyTrashed()->get();
            $isTrashedView = false;
        }

        return view('admin.staff.index', compact('staff', 'trashedStaff', 'isTrashedView'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    /**
     * Display the specified staff member.
     */
    public function show(User $staff)
    {
        return view('admin.staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(User $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, User $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staff->user_id . ',user_id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $staff->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $staff->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(User $staff)
    {
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }

    /**
     * Restore the specified staff member from trash.
     */
    public function restore($id)
    {
        $staff = User::staff()->onlyTrashed()->findOrFail($id);
        $staff->restore();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member restored successfully.');
    }

    /**
     * Permanently delete the specified staff member.
     */
    public function forceDelete($id)
    {
        $staff = User::staff()->onlyTrashed()->findOrFail($id);
        $staff->forceDelete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member permanently deleted.');
    }

    public function exportExcel()
    {
        $fileName = 'pengguna.xlsx';
        return Excel::download(new StaffExport, $fileName);
    }
}
