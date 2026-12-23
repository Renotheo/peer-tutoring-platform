<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['tutorProfile.user', 'tutorProfile.subject'])
            ->where('student_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tutor_profile_id' => 'required|exists:tutor_profiles,id',
            'schedule_time' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ]);

        Booking::create([
            'student_id' => Auth::id(),
            'tutor_profile_id' => $request->tutor_profile_id,
            'schedule_time' => $request->schedule_time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Jadwal tutoring berhasil diajukan!');
    }

    public function tutorRequests()
    {
        $bookings = Booking::with(['student', 'tutorProfile.subject'])
            ->whereHas('tutorProfile', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('bookings.tutor-requests', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,completed',
        ]);

        if ($booking->tutorProfile->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status jadwal berhasil diperbarui!');
    }
}
