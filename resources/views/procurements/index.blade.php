<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Paket Pengadaan (E-Procurement)
            </h2>
            @if(Auth::user()->role === 'buyer')
                <a href="{{ route('procurements.create') }}" style="background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; text-decoration: none;" class="text-sm">
                    + Buat Paket Pengadaan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Judul Paket</th>
                            <th class="p-3 border">Pagu Anggaran</th>
                            <th class="p-3 border">Batas Akhir</th>
                            <th class="p-3 border">Status</th>
                            <th class="p-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($procurements as $item)
                            <tr>
                                <td class="p-3 border font-semibold">{{ $item->title }}</td>
                                <td class="p-3 border">Rp {{ number_format($item->budget, 0, ',', '.') }}</td>
                                <td class="p-3 border">{{ $item->deadline }}</td>
                                <td class="p-3 border uppercase font-bold">{{ $item->status }}</td>
                                <td class="p-3 border">
                                    <a href="{{ route('procurements.show', $item) }}" style="background-color: #4f46e5; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none;" class="text-sm">
                                        Detail & Penawaran
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Belum ada paket pengadaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>