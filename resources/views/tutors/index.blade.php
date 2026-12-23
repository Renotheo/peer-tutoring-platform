<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Direktori Peer-Tutor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($tutors as $tutor)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $tutor->user->name }}</h3>
                                <p class="text-sm text-indigo-600 font-medium">
                                    {{ $tutor->subject->name }} ({{ $tutor->subject->code }})
                                </p>
                            </div>
                        </div>

                        <p class="text-gray-600 text-sm mb-3">{{ $tutor->bio }}</p>
                        <p class="text-xs text-gray-500 mb-4">
                            <strong>Jadwal Tersedia:</strong> {{ $tutor->availability }}
                        </p>

                        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-3 border-t pt-4">
                            @csrf
                            <input type="hidden" name="tutor_profile_id" value="{{ $tutor->id }}">

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Tanggal & Waktu</label>
                                <input type="datetime-local" name="schedule_time" required
                                    class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                <textarea name="notes" rows="2" placeholder="Topik yang ingin ditanyakan..."
                                    class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md text-sm transition">
                                Ajukan Jadwal
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-6 rounded-lg shadow text-center text-gray-500">
                        Belum ada data tutor tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>