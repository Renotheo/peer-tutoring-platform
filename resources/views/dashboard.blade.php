<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $user = Auth::user();
        $role = $user->role;

        // Data ringkasan sesuai role
        if ($role === 'admin') {
            $totalSubjects = \App\Models\Subject::count();
            $totalTutors = \App\Models\TutorProfile::count();
            $totalBookings = \App\Models\Booking::count();
        } elseif ($role === 'tutor') {
            $tutorProfileId = optional($user->tutorProfile)->id;
            $pendingRequests = $tutorProfileId
                ? \App\Models\Booking::where('tutor_profile_id', $tutorProfileId)->where('status', 'pending')->count()
                : 0;
            $approvedSessions = $tutorProfileId
                ? \App\Models\Booking::where('tutor_profile_id', $tutorProfileId)->where('status', 'approved')->count()
                : 0;
        } else {
            // Student
            $myBookings = \App\Models\Booking::where('student_id', $user->id)->count();
            $myApproved = \App\Models\Booking::where('student_id', $user->id)->where('status', 'approved')->count();
            $availableTutors = \App\Models\TutorProfile::count();
        }
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu Sambutan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    Halo, {{ $user->name }}!
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Anda masuk sebagai
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">
                        {{ ucfirst($role) }}
                    </span>
                </p>
            </div>

            <!-- Kartu Ringkasan & Tombol Pintas -->
            @if ($role === 'admin')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Total Mata Kuliah</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalSubjects }}</div>
                        <a href="{{ route('admin.subjects') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Kelola Matkul →
                        </a>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Total Tutor Terdaftar</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalTutors }}</div>
                        <a href="{{ route('admin.tutors') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Lihat Daftar Tutor →
                        </a>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Total Sesi Booking</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBookings }}</div>
                        <a href="{{ route('tutors.index') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Buka Direktori Tutor →
                        </a>
                    </div>
                </div>

            @elseif ($role === 'tutor')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Permintaan Masuk (Pending)</div>
                        <div class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingRequests }}</div>
                        <a href="{{ route('tutor.requests') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Proses Permintaan →
                        </a>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Sesi Disetujui (Approved)</div>
                        <div class="text-3xl font-bold text-green-600 mt-2">{{ $approvedSessions }}</div>
                        <a href="{{ route('tutor.requests') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Lihat Jadwal Tutor →
                        </a>
                    </div>
                </div>

            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Total Pengajuan Saya</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $myBookings }}</div>
                        <a href="{{ route('bookings.index') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Lihat Jadwal Saya →
                        </a>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Sesi Disetujui</div>
                        <div class="text-3xl font-bold text-green-600 mt-2">{{ $myApproved }}</div>
                        <a href="{{ route('bookings.index') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Cek Status →
                        </a>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-500">Tutor Tersedia</div>
                        <div class="text-3xl font-bold text-indigo-600 mt-2">{{ $availableTutors }}</div>
                        <a href="{{ route('tutors.index') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline font-medium">
                            Cari Tutor →
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>