<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Jadwal Tutoring Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Tutor</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mata Kuliah</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu Sesi</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Catatan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">
                                        {{ $booking->tutorProfile->user->name }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $booking->tutorProfile->subject->name }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ \Carbon\Carbon::parse($booking->schedule_time)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $booking->notes ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full font-semibold
                                            @if ($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif ($booking->status === 'approved') bg-green-100 text-green-800
                                            @elseif ($booking->status === 'rejected') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada jadwal tutoring yang diajukan.
                                        <a href="{{ route('tutors.index') }}" class="text-indigo-600 underline">Cari Tutor Sekarang</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>