<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <a href="{{ route('procurements.index') }}" style="font-size: 13px; color: #0284c7; text-decoration: none; font-weight: 500;">
                    ← Kembali ke Paket Pengadaan
                </a>
                <h2 style="font-size: 22px; font-weight: 700; color: #0f172a; margin: 4px 0 0 0;">
                    {{ $procurement->title }}
                </h2>
            </div>
            <span style="padding: 6px 14px; border-radius: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;
                {{ $procurement->status === 'awarded' ? 'background-color: #0f172a; color: #ffffff;' : 'background-color: #e0f2fe; color: #0369a1;' }}">
                {{ strtoupper($procurement->status) }}
            </span>
        </div>
    </x-slot>

    <div style="padding: 28px 16px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">

            @if (session('success'))
                <div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 8px; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan Informasi Paket --}}
            <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 12px; padding: 20px 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px;">
                <div style="flex: 1 1 500px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                        Deskripsi & Spesifikasi
                    </div>
                    <p style="font-size: 14px; color: #334155; line-height: 1.6; margin: 8px 0 0 0;">
                        {{ $procurement->description }}
                    </p>
                </div>

                <div style="background-color: #0f172a; color: #ffffff; border-radius: 10px; padding: 16px 20px; min-width: 240px;">
                    <div style="font-size: 11px; font-weight: 600; color: #7dd3fc; text-transform: uppercase; letter-spacing: 0.5px;">
                        Pagu Anggaran
                    </div>
                    <div style="font-size: 22px; font-weight: 700; margin-top: 4px;">
                        Rp {{ number_format($procurement->budget, 0, ',', '.') }}
                    </div>
                    <div style="margin-top: 12px; padding-top: 10px; border-top: 1px solid #334155; display: flex; justify-content: space-between; font-size: 12px;">
                        <span style="color: #94a3b8;">Batas Akhir</span>
                        <span style="font-weight: 600; color: #ffffff;">{{ $procurement->deadline }}</span>
                    </div>
                </div>
            </div>

            {{-- Tabel Penawaran & Evaluasi --}}
            <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                <div style="padding: 16px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">
                            Daftar Penawaran & Peringkat Evaluasi PBO ({{ count($evaluatedBids) }})
                        </h3>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">
                            Perhitungan otomatis skor evaluasi dan PPN 11% dari setiap penawaran.
                        </p>
                    </div>

                    <div style="display: inline-flex; background-color: #f1f5f9; padding: 4px; border-radius: 8px; gap: 4px;">
                        <a href="{{ route('procurements.show', [$procurement, 'eval_mode' => 'best_value']) }}"
                           style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;
                           {{ $evalMode === 'best_value' ? 'background-color: #0284c7; color: #ffffff;' : 'color: #475569;' }}">
                            Mode Best Value
                        </a>
                        <a href="{{ route('procurements.show', [$procurement, 'eval_mode' => 'lowest_price']) }}"
                           style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;
                           {{ $evalMode === 'lowest_price' ? 'background-color: #0284c7; color: #ffffff;' : 'color: #475569;' }}">
                            Mode Lowest Price
                        </a>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                        <thead>
                            <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #64748b; font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px;">
                                <th style="padding: 12px 16px; text-align: center; width: 64px;">Rank</th>
                                <th style="padding: 12px 16px;">Vendor</th>
                                <th style="padding: 12px 16px; text-align: right; white-space: nowrap;">Harga Penawaran</th>
                                <th style="padding: 12px 16px; text-align: right; white-space: nowrap;">Total (+ PPN 11%)</th>
                                <th style="padding: 12px 16px; text-align: center; white-space: nowrap;">Skor PBO</th>
                                <th style="padding: 12px 16px;">Proposal</th>
                                <th style="padding: 12px 16px; text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($evaluatedBids as $index => $item)
                                @php $bid = $item['bid']; @endphp
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 16px; text-align: center;">
                                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%; font-size: 12px; font-weight: 700;
                                            {{ $index === 0 ? 'background-color: #0f172a; color: #ffffff;' : 'background-color: #f1f5f9; color: #475569;' }}">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td style="padding: 16px; font-weight: 600; color: #0f172a; white-space: nowrap;">
                                        {{ $bid->vendor->company_name ?? $bid->vendor->name ?? '-' }}
                                    </td>
                                    <td style="padding: 16px; text-align: right; color: #334155; white-space: nowrap;">
                                        Rp {{ number_format($bid->offer_price, 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 16px; text-align: right; font-weight: 600; color: #0f172a; white-space: nowrap;">
                                        Rp {{ number_format($item['grand_total'], 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 16px; text-align: center; white-space: nowrap;">
                                        <div style="font-size: 15px; font-weight: 700; color: #0284c7;">{{ $item['score'] }}</div>
                                        <div style="font-size: 10px; color: #94a3b8;">{{ $item['code'] }}</div>
                                    </td>
                                    <td style="padding: 16px; color: #475569; font-size: 12px; line-height: 1.5; max-width: 300px;">
                                        {{ $bid->proposal }}
                                    </td>
                                    <td style="padding: 16px; text-align: center; white-space: nowrap;">
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase;
                                            {{ $bid->status === 'accepted' ? 'background-color: #dcfce7; color: #166534;' : 'background-color: #f1f5f9; color: #475569;' }}">
                                            {{ strtoupper($bid->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 40px 24px; text-align: center; color: #94a3b8; font-size: 13px;">
                                        Belum ada penawaran vendor yang masuk.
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