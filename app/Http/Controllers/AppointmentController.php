<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Hospital;

class AppointmentController extends Controller
{
    // Show Appointment Request Form
    public function create()
    {
        $parent = Auth::user()->parents;

        if (!$parent) {
            abort(403, 'Parent profile not found.');
        }

        $children = $parent->children()->get();

        $hospitals = Hospital::orderBy('hospital_name')->get();

        return view('parent.request-appointment', compact(
            'children',
            'hospitals'
        ));
    }

    // Save Appointment Request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_id' => 'required|integer|exists:children,id',
            'hospital_id' => 'required|integer|exists:hospitals,id',
            'vaccine_name' => 'required|string|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
        ]);

        $parent = Auth::user()->parents;

        if (!$parent) {
            abort(403, 'Parent profile not found.');
        }

        // Make sure the selected child belongs to this parent
        $child = $parent->children()
            ->where('id', $validated['child_id'])
            ->first();

        if (!$child) {
            abort(403, 'You cannot request an appointment for this child.');
        }

        // Create the appointment request
        $parent->appointments()->create([
            'child_id' => $child->id,
            'hospital_id' => $validated['hospital_id'],
            'vaccine_name' => $validated['vaccine_name'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
        ]);

        return redirect('/parent/dashboard')
            ->with('success', 'Appointment request submitted successfully!');
    }
}
