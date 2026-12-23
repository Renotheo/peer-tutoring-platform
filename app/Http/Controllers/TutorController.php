<?php

namespace App\Http\Controllers;

use App\Models\TutorProfile;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = TutorProfile::with(['user', 'subject'])->get();
        return view('tutors.index', compact('tutors'));
    }
}