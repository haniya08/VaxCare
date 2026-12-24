<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Children;
use App\Models\Parents;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function editProfile()
    {
        return view('admin.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $previousImage = $user->profile_image;

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('admin-profiles', 'public');
        }

        $user->update($validated);

        if (isset($validated['profile_image']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Your profile has been updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.profile.edit')
            ->with('password_success', 'Your password has been changed successfully.');
    }

    // Admin Dashboard
    public function dashboard()
    {
        $appointments = Appointment::with([
            'parent.user',
            'child',
            'hospital'
        ])->latest()->get();

        $pendingAppointments = Appointment::where('status', 'pending')->count();

        $childrenCount = Children::count();

        $parentsCount = Parents::count();

        $hospitalsCount = Hospital::count();

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'appointments',
            'pendingAppointments',
            'childrenCount',
            'parentsCount',
            'hospitalsCount',
            'recentUsers'
        ));
    }

    // Approve Appointment Request
    public function approveAppointment(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'pending') {
            return redirect('/admin/dashboard')
                ->with('error', 'This appointment has already been processed.');
        }

        $appointment->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_note' => $request->admin_note,
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Appointment approved successfully!');
    }

    // Reject Appointment Request
    public function rejectAppointment(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'pending') {
            return redirect('/admin/dashboard')
                ->with('error', 'This appointment has already been processed.');
        }

        $appointment->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Appointment rejected successfully!');
    }

// Admin Appointments Page
public function appointments()
{
    $appointments = Appointment::with([
        'parent.user',
        'child',
        'hospital'
    ])->latest()->get();

    $totalAppointments = $appointments->count();

    $pendingCount = $appointments->where('status', 'pending')->count();

    $approvedCount = $appointments->where('status', 'approved')->count();

    $rejectedCount = $appointments->where('status', 'rejected')->count();

    return view('admin.appointments', compact(
        'appointments',
        'totalAppointments',
        'pendingCount',
        'approvedCount',
        'rejectedCount'
    ));
}


public function children()
{
    $children = Children::with('parent.user')
        ->latest()
        ->get();

    $childrenCount = $children->count();

    return view('admin.children', compact(
        'children',
        'childrenCount'
    ));
}


    // Admin: Vaccination Records
    public function vaccinationRecords(Request $request)
    {
        $query = Appointment::with([
            'parent.user',
            'child',
            'hospital'
       ])->where(function ($q) {
    $q->whereNotNull('vaccination_status')
      ->orWhere('status', 'rejected');
});

        // Search by child or parent
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('child', function ($childQuery) use ($search) {
                    $childQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('parent.user', function ($parentQuery) use ($search) {
                    $parentQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by hospital
        if ($request->filled('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        // Filter by vaccine
        if ($request->filled('vaccine_name')) {
            $query->where('vaccine_name', $request->vaccine_name);
        }

        // Filter by outcome
        if ($request->filled('outcome')) {
            if ($request->outcome === 'rejected') {
                $query->where('status', 'rejected');
            } else {
                $query->where('vaccination_status', $request->outcome);
            }
        }

        // Date range filters
        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        $records = $query->latest('completed_at')
            ->paginate(15)
            ->withQueryString();

        // Overall summary
        $totalRecords = Appointment::whereNotNull('vaccination_status')->count();

        $vaccinatedCount = Appointment::where(
            'vaccination_status', 'vaccinated'
        )->count();

        $notVaccinatedCount = Appointment::where(
            'vaccination_status', 'not_vaccinated'
        )->count();

        $awaitingCount = Appointment::where('status', 'approved')
            ->whereNull('vaccination_status')
            ->count();

        // Filter dropdown data
        $hospitals = Hospital::orderBy('hospital_name')->get();

        $vaccines = Appointment::whereNotNull('vaccination_status')
            ->whereNotNull('vaccine_name')
            ->distinct()
            ->orderBy('vaccine_name')
            ->pluck('vaccine_name');

        // Hospital-wise statistics
        $hospitalStats = Hospital::withCount([
            'appointments as total_records' => function ($q) {
                $q->whereNotNull('vaccination_status');
            },
            'appointments as vaccinated_count' => function ($q) {
                $q->where('vaccination_status', 'vaccinated');
            },
            'appointments as not_vaccinated_count' => function ($q) {
                $q->where('vaccination_status', 'not_vaccinated');
            },
        ])->orderBy('hospital_name')->get();

        return view('admin.vaccination-records', compact(
            'records',
            'totalRecords',
            'vaccinatedCount',
            'notVaccinatedCount',
            'awaitingCount',
            'hospitals',
            'vaccines',
            'hospitalStats'
        ));
    }

    // Admin: Export filtered vaccination records
    public function exportVaccinationRecords(Request $request)
    {
        $query = Appointment::with([
            'parent.user',
            'child',
            'hospital'
        ])->where(function ($q) {
    $q->whereNotNull('vaccination_status')
      ->orWhere('status', 'rejected');
});

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('child', function ($childQuery) use ($search) {
                    $childQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('parent.user', function ($parentQuery) use ($search) {
                    $parentQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        if ($request->filled('vaccine_name')) {
            $query->where('vaccine_name', $request->vaccine_name);
        }

      if ($request->filled('outcome')) {
    if ($request->outcome === 'rejected') {
        $query->where('status', 'rejected');
    } else {
        $query->where('vaccination_status', $request->outcome);
    }
}

        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        $records = $query->latest('completed_at')->get();

        return response()->streamDownload(function () use ($records) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Child',
                'Parent',
                'Hospital',
                'Vaccine',
                'Appointment Date',
                'Outcome',
                'Notes',
                'Completed At'
            ]);

            foreach ($records as $record) {
                fputcsv($file, [
                    $record->child->name ?? 'N/A',
                    $record->parent->user->name ?? 'N/A',
                    $record->hospital->hospital_name ?? 'N/A',
                    $record->vaccine_name ?? 'N/A',
                    $record->appointment_date?->format('Y-m-d'),
                  $record->status === 'rejected'
    ? 'Rejected'
    : $record->vaccination_status,
                    $record->status === 'rejected'
    ? $record->admin_note
    : $record->vaccination_notes,
                    $record->completed_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        }, 'vaxcare-vaccination-records.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

}
