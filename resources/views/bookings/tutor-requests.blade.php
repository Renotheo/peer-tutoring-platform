<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permintaan Jadwal Masuk (Tutor)') }}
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
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mahasiswa</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mata Kuliah</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu Sesi</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Catatan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $booking->student->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $booking->tutorProfile->subject->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ \Carbon\Carbon::parse($booking->schedule_time)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $booking->notes ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full font-semibold
                                            @if ($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif ($booking->status === 'approved') bg-green-100 text-green-800
                                            @elseif ($booking->status === 'rejected') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 space-x-2">
                                        @if ($booking->status === 'pending')
                                            <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded">
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif ($booking->status === 'approved')
                                            <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs px-3 py-1 rounded">
                                                    Tandai Selesai
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-xs">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada permintaan jadwal masuk.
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