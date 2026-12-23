<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function subjects()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }

        $subjects = Subject::latest()->get();
        return view('admin.subjects', compact('subjects'));
    }

    public function storeSubject(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }

        $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code',
            'name' => 'required|string|max:100',
        ]);

        Subject::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
        ]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function destroySubject(Subject $subject)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }

        $subject->delete();
        return back()->with('success', 'Mata kuliah berhasil dihapus!');
    }

    public function tutors()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }

        $tutors = TutorProfile::with(['user', 'subject'])->latest()->get();
        return view('admin.tutors', compact('tutors'));
    }
}
