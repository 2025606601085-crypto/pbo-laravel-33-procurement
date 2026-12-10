<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pengadaan: {{ $procurement->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2">
                <p><strong>Pembuat Paket:</strong> {{ $procurement->user->name }}</p>
                <p><strong>Pagu Anggaran:</strong> Rp {{ number_format($procurement->budget, 0, ',', '.') }}</p>
                <p><strong>Batas Akhir:</strong> {{ $procurement->deadline }}</p>
                <p><strong>Status:</strong> <span class="uppercase font-bold">{{ $procurement->status }}</span></p>
                <p class="pt-2"><strong>Deskripsi:</strong><br>{{ $procurement->description }}</p>
            </div>

            @if(Auth::user()->role === 'vendor' && $procurement->status === 'open')
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Ajukan Penawaran (Bidding)</h3>
                    <form action="{{ route('bids.store', $procurement) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium">Harga Penawaran (Maks. Rp {{ number_format($procurement->budget, 0, ',', '.') }})</label>
                            <input type="number" name="offer_price" max="{{ $procurement->budget }}" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Proposal / Catatan Penawaran</label>
                            <textarea name="proposal" rows="3" class="w-full border-gray-300 rounded mt-1" required></textarea>
                        </div>
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" class="text-sm">
                            Kirim Penawaran
                        </button>
                    </form>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4">Daftar Penawaran Masuk ({{ $procurement->bids->count() }})</h3>
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Vendor</th>
                            <th class="p-3 border">Harga Penawaran</th>
                            <th class="p-3 border">Proposal</th>
                            <th class="p-3 border">Status</th>
                            @if(Auth::user()->role === 'buyer' && $procurement->status === 'open')
                                <th class="p-3 border">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($procurement->bids as $bid)
                            <tr>
                                <td class="p-3 border font-semibold">{{ $bid->vendor->company_name }}</td>
                                <td class="p-3 border">Rp {{ number_format($bid->offer_price, 0, ',', '.') }}</td>
                                <td class="p-3 border">{{ $bid->proposal }}</td>
                                <td class="p-3 border uppercase font-bold">{{ $bid->status }}</td>
                                @if(Auth::user()->role === 'buyer' && $procurement->status === 'open')
                                    <td class="p-3 border">
                                        <form action="{{ route('bids.accept', $bid) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" style="background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" class="text-sm">
                                                Pilih Pemenang
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Belum ada penawaran masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>