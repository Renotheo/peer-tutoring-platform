<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Tutor Terdaftar (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Tutor</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Email</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mata Kuliah</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Jadwal Tersedia</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tutors as $tutor)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $tutor->user->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $tutor->user->email }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $tutor->subject->name }} ({{ $tutor->subject->code }})</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $tutor->availability }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada tutor terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>