<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Paket Pengadaan</h2>
            @if(Auth::user()->role === 'buyer')
                <a href="{{ route('procurements.create') }}" style="background-color: #2563eb; color: white; padding: 8px 14px; border-radius: 6px; font-weight: 600;">+ Buat Paket Baru</a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('procurements.index') }}" class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-3 items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul paket pengadaan..." class="border rounded px-3 py-2 w-64">
                <select name="status" class="border rounded px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>OPEN</option>
                    <option value="awarded" {{ request('status') === 'awarded' ? 'selected' : '' }}>AWARDED</option>
                </select>
                <button type="submit" style="background-color: #1f2937; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600;">Cari / Filter</button>
                <a href="{{ route('procurements.index') }}" class="text-sm text-gray-600 underline">Reset</a>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Judul Paket</th>
                            <th class="p-3 border">Pagu Anggaran</th>
                            <th class="p-3 border">Batas Waktu</th>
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
                                    <a href="{{ route('procurements.show', $item) }}" style="background-color: #2563eb; color: white; padding: 5px 12px; border-radius: 5px; font-size: 0.875rem;">Detail & Penawaran</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-gray-500">Data pengadaan tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>