<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Children;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HospitalController extends Controller
{
    // Admin: View all registered hospitals
    public function index()
    {
        $hospitals = Hospital::with('user')
            ->latest()
            ->get();

        $hospitalsCount = $hospitals->count();

        return view('admin.hospitals', compact(
            'hospitals',
            'hospitalsCount'
        ));
    }

    // Hospital: Dashboard
    public function dashboard()
    {
        $hospital = Hospital::where('user_id', auth()->id())
            ->firstOrFail();

        $appointments = $hospital->appointments()
            ->with(['parent.user', 'child'])
            ->where('status', 'approved')
            ->latest('appointment_date')
            ->get();

        $totalAppointments = $appointments->count();

        $upcomingAppointments = $appointments
            ->where('appointment_date', '>=', today())
            ->count();

        $pastAppointments = $appointments
            ->where('appointment_date', '<', today())
            ->count();

        $recentAppointments = $appointments->take(5);

        return view('hospital.dashboard', compact(
            'hospital',
            'appointments',
            'totalAppointments',
            'upcomingAppointments',
            'pastAppointments',
            'recentAppointments'
        ));
    }


    // Hospital: View approved appointments
    public function appointments()
    {
        $hospital = Hospital::where('user_id', auth()->id())
            ->firstOrFail();

        $appointments = $hospital->appointments()
            ->with(['parent.user', 'child'])
            ->where('status', 'approved')
            ->latest('appointment_date')
            ->get();

        return view('hospital.appointments', compact(
            'hospital',
            'appointments'
        ));
    }

    // Hospital: Update vaccination outcome
    public function updateOutcome(Request $request, Appointment $appointment)
    {
        $hospital = Hospital::where('user_id', auth()->id())
            ->firstOrFail();

        // Ensure this appointment belongs to this hospital
        $appointment = $hospital->appointments()
            ->where('status', 'approved')
            ->where('id', $appointment->id)
            ->firstOrFail();

        $validated = $request->validate([
            'vaccination_status' => 'required|in:vaccinated,not_vaccinated',
            'vaccination_notes' => 'nullable|required_if:vaccination_status,not_vaccinated|string|max:1000',
        ]);

        $appointment->vaccination_status = $validated['vaccination_status'];
        $appointment->vaccination_notes = $validated['vaccination_notes'] ?? null;
        $appointment->completed_at = now();

        $appointment->save();

        return back()->with('success', 'Vaccination outcome updated successfully.');
    }

    // Hospital: View vaccination records
public function vaccinationRecords()
{
    $hospital = Hospital::where('user_id', auth()->id())
        ->firstOrFail();

    $records = $hospital->appointments()
        ->with(['parent.user', 'child'])
        ->whereNotNull('vaccination_status')
        ->latest('completed_at')
        ->get();

    $vaccinatedCount = $records->where(
        'vaccination_status', 'vaccinated'
    )->count();

    $notVaccinatedCount = $records->where(
        'vaccination_status', 'not_vaccinated'
    )->count();

    return view('hospital.vaccination-records', compact(
        'hospital',
        'records',
        'vaccinatedCount',
        'notVaccinatedCount'
    ));
}


    // Hospital: Patient Directory
    public function patients()
    {
        $hospital = Hospital::where('user_id', auth()->id())
            ->firstOrFail();

        $patients = Children::whereHas('appointments', function ($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })
            ->with([
                'parent.user',
                'appointments' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id)
                        ->latest('appointment_date');
                }
            ])
            ->withCount([
                'appointments as successful_doses_count' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id)
                        ->where('vaccination_status', 'vaccinated');
                },
                'appointments as total_appointments_count' => function ($query) use ($hospital) {
                    $query->where('hospital_id', $hospital->id);
                }
            ])
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $patientsCount = Children::whereHas('appointments', function ($query) use ($hospital) {
            $query->where('hospital_id', $hospital->id);
        })->count();

        return view('hospital.patients', compact(
            'hospital',
            'patients',
            'patientsCount'
        ));
    }


    // Show Hospital Profile
    public function editProfile()
    {
        $user = auth()->user();

        $hospital = Hospital::where('user_id', $user->id)
            ->firstOrFail();

        return view('hospital.profile', compact('hospital', 'user'));
    }

    
// Update Hospital Profile
public function updateProfile(Request $request)
{
    $user = auth()->user();

    $hospital = Hospital::where('user_id', $user->id)
        ->firstOrFail();

    $validated = $request->validate([
        'hospital_name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        'address' => 'required|string|max:255',
        'location' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Upload new profile image if provided
    if ($request->hasFile('profile_image')) {

        // Delete previous image
        if ($hospital->profile_image) {
            Storage::disk('public')->delete($hospital->profile_image);
        }

        // Store new image
        $validated['profile_image'] = $request
            ->file('profile_image')
            ->store('hospital-profiles', 'public');
    }

    $hospital->update([
        'hospital_name' => $validated['hospital_name'],
        'address' => $validated['address'],
        'location' => $validated['location'] ?? null,
        'phone' => $validated['phone'] ?? null,
        'profile_image' => $validated['profile_image'] ?? $hospital->profile_image,
    ]);

    $user->update([
        'name' => $validated['hospital_name'],
        'email' => $validated['email'],
    ]);

    return back()->with('success', 'Hospital profile updated successfully.');
}

    // Update Hospital Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

}
