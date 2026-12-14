<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rekapitulasi Kontrak (SPK) & Laporan Pengadaan</h2>
            <button onclick="window.print()" style="background-color: #16a34a; color: white; padding: 8px 14px; border-radius: 6px; font-weight: 600;">Cetak Laporan</button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-600">
                    Total Nilai Kontrak Terbit: <strong class="text-gray-900">Rp {{ number_format($contracts->sum('grand_total'), 0, ',', '.') }}</strong> (Sudah termasuk PPN 11%)
                </div>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">No. Kontrak SPK</th>
                            <th class="p-3 border">Paket Pengadaan</th>
                            <th class="p-3 border">Vendor Pemenang</th>
                            <th class="p-3 border">Nilai Dasar</th>
                            <th class="p-3 border">PPN (11%)</th>
                            <th class="p-3 border">Grand Total</th>
                            <th class="p-3 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contracts as $contract)
                            <tr>
                                <td class="p-3 border font-bold">{{ $contract->contract_number }}</td>
                                <td class="p-3 border">{{ $contract->procurement->title }}</td>
                                <td class="p-3 border">{{ $contract->bid->vendor->company_name }}</td>
                                <td class="p-3 border">Rp {{ number_format($contract->total_amount, 0, ',', '.') }}</td>
                                <td class="p-3 border">Rp {{ number_format($contract->tax_amount, 0, ',', '.') }}</td>
                                <td class="p-3 border font-bold text-green-700">Rp {{ number_format($contract->grand_total, 0, ',', '.') }}</td>
                                <td class="p-3 border uppercase font-bold">{{ $contract->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada kontrak SPK yang diterbitkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>