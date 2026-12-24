<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Children;
use App\Models\Appointment;

class ChildrenController extends Controller
{
  
public function dashboard()
{
    $parent = Auth::user()->parents;

    $children = $parent
        ? $parent->children()->latest()->get()
        : collect();

    $completedVaccinationsCount = 0;
    $upcomingVaccinationsCount = 0;

    if ($parent) {

        // Total successfully completed vaccinations
        $completedVaccinationsCount = Appointment::where('parent_id', $parent->id)
            ->where('vaccination_status', 'vaccinated')
            ->count();

        // Approved appointments scheduled for today or later
        $upcomingVaccinationsCount = Appointment::where('parent_id', $parent->id)
            ->where('status', 'approved')
            ->whereDate('appointment_date', '>=', today())
            ->whereNull('vaccination_status')
            ->count();
    }

    return view('parent.dashboard', compact(
        'children',
        'completedVaccinationsCount',
        'upcomingVaccinationsCount'
    ));
}

    // Show Add Child Form
    public function create()
    {
        return view('parent.add-child');
    }

    // Save Child Information
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:male,female',
            'birth_certificate_number' => 'nullable|string|max:255',
        ]);

        $parent = Auth::user()->parents;

        if (!$parent) {
            abort(403, 'Parent profile not found.');
        }

        Children::create([
            'parent_id' => $parent->id,
            'name' => $validated['name'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'birth_certificate_number' => $validated['birth_certificate_number'] ?? null,
        ]);

        return redirect('/parent/dashboard')
            ->with('success', 'Child registered successfully!');
    }
}
