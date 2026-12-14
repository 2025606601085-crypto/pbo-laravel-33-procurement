<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $procurement->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded font-semibold">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm space-y-2">
                <p><strong>Deskripsi:</strong> {{ $procurement->description }}</p>
                <p><strong>Pagu Anggaran:</strong> Rp {{ number_format($procurement->budget, 0, ',', '.') }}</p>
                <p><strong>Batas Akhir:</strong> {{ $procurement->deadline }} | <strong>Status:</strong> <span class="uppercase font-bold">{{ $procurement->status }}</span></p>
                @if($procurement->contract)
                    <p class="p-3 bg-blue-50 border border-blue-200 rounded text-blue-900">
                        <strong>No. Kontrak SPK Terbit:</strong> {{ $procurement->contract->contract_number }} (Total + PPN 11%: Rp {{ number_format($procurement->contract->grand_total, 0, ',', '.') }})
                    </p>
                @endif
            </div>

            @if(Auth::user()->role === 'vendor' && $procurement->status === 'open')
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-bold text-lg mb-4">Ajukan Penawaran (Bidding)</h3>
                    <form action="{{ route('bids.store', $procurement) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium">Harga Penawaran (Maks. Rp {{ number_format($procurement->budget, 0, ',', '.') }})</label>
                            <input type="number" name="offer_price" required class="mt-1 block w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Proposal / Catatan Penawaran</label>
                            <textarea name="proposal" rows="3" required class="mt-1 block w-full border rounded p-2"></textarea>
                        </div>
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600;">Kirim Penawaran</button>
                    </form>
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm space-y-4">
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <h3 class="font-bold text-lg">Daftar Penawaran & Peringkat Evaluasi PBO ({{ count($evaluatedBids) }})</h3>
                    <div class="space-x-2">
                        <a href="{{ route('procurements.show', ['procurement' => $procurement, 'eval_mode' => 'best_value']) }}"
                           style="padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; {{ $evalMode === 'best_value' ? 'background-color: #2563eb; color: white;' : 'background-color: #e5e7eb; color: #1f2937;' }}">
                           Mode Best Value
                        </a>
                        <a href="{{ route('procurements.show', ['procurement' => $procurement, 'eval_mode' => 'lowest_price']) }}"
                           style="padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; {{ $evalMode === 'lowest_price' ? 'background-color: #2563eb; color: white;' : 'background-color: #e5e7eb; color: #1f2937;' }}">
                           Mode Lowest Price
                        </a>
                    </div>
                </div>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Rank</th>
                            <th class="p-3 border">Vendor</th>
                            <th class="p-3 border">Harga Penawaran</th>
                            <th class="p-3 border">Total (+ PPN 11%)</th>
                            <th class="p-3 border">Skor PBO</th>
                            <th class="p-3 border">Proposal</th>
                            <th class="p-3 border">Status / Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluatedBids as $index => $row)
                            @php $bid = $row['bid']; @endphp
                            <tr>
                                <td class="p-3 border font-bold">#{{ $index + 1 }}</td>
                                <td class="p-3 border font-semibold">{{ $bid->vendor->company_name }}</td>
                                <td class="p-3 border">Rp {{ number_format($bid->offer_price, 0, ',', '.') }}</td>
                                <td class="p-3 border">Rp {{ number_format($row['grand_total'], 0, ',', '.') }}</td>
                                <td class="p-3 border font-bold text-blue-700">{{ $row['score'] }} <span class="text-xs text-gray-500">({{ $row['code'] }})</span></td>
                                <td class="p-3 border">{{ $bid->proposal }}</td>
                                <td class="p-3 border">
                                    <span class="uppercase font-bold block mb-1">{{ $bid->status }}</span>
                                    @if(Auth::user()->role === 'buyer' && $procurement->status === 'open')
                                        <form action="{{ route('bids.accept', $bid) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" style="background-color: #2563eb; color: white; padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; font-weight: 600;">Pilih Pemenang</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada penawaran masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>