<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Tutor
        $tutor = User::create([
            'name' => 'Budi Santoso',
            'email' => 'tutor@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'tutor',
        ]);

        // 3. Akun Student (Mahasiswa)
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'student@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // 4. Mata Kuliah
        $web = Subject::create(['name' => 'Pemrograman Web', 'code' => 'IF101']);
        $strukdat = Subject::create(['name' => 'Struktur Data', 'code' => 'IF102']);
        Subject::create(['name' => 'Basis Data', 'code' => 'IF103']);

        // 5. Profil Tutor
        TutorProfile::create([
            'user_id' => $tutor->id,
            'subject_id' => $web->id,
            'bio' => 'Asisten lab Pemrograman Web, fokus di Laravel & Tailwind.',
            'availability' => 'Senin & Rabu 15:00 - 17:00',
        ]);
    }
}