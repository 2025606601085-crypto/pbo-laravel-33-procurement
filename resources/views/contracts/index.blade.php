<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">Kontrak & Laporan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">Rekapitulasi Surat Perintah Kerja (SPK) dan perhitungan PPN 11%.</p>
            </div>
            <button onclick="window.print()" style="background: #0f172a; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer;">
                Cetak Laporan
            </button>
        </div>
    </x-slot>

    <div style="background: #f8fafc; min-height: calc(100vh - 130px); padding: 32px 16px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

            <!-- Ringkasan (Senada dengan Dashboard: Putih, Navy, Sky Blue) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Jumlah SPK Terbit</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ $contracts->count() }}</div>
                </div>

                <div style="background: #0f172a; border: 1px solid #0f172a; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #bae6fd; text-transform: uppercase; letter-spacing: 0.04em;">Total Nilai Kontrak (Inc. PPN 11%)</div>
                    <div style="font-size: 1.75rem; font-weight: 800; color: #ffffff; margin-top: 6px;">Rp {{ number_format($contracts->sum('grand_total'), 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Tabel Rekapitulasi Kontrak -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Daftar Surat Perintah Kerja</h3>
                    <span style="font-size: 0.8rem; color: #64748b;">Diperbarui otomatis saat pemenang ditetapkan</span>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                        <thead>
                            <tr style="background: #f8fafc; color: #475569; text-align: left;">
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">No. Kontrak SPK</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Paket Pengadaan</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Vendor Pemenang</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Nilai Dasar</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">PPN (11%)</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Grand Total</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600; text-align: right;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contracts as $contract)
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 14px 24px; font-weight: 600; color: #0284c7;">{{ $contract->contract_number }}</td>
                                    <td style="padding: 14px 24px; font-weight: 600; color: #0f172a;">{{ $contract->procurement->title }}</td>
                                    <td style="padding: 14px 24px; color: #334155;">{{ $contract->bid->vendor->company_name }}</td>
                                    <td style="padding: 14px 24px; color: #475569;">Rp {{ number_format($contract->total_amount, 0, ',', '.') }}</td>
                                    <td style="padding: 14px 24px; color: #64748b;">Rp {{ number_format($contract->tax_amount, 0, ',', '.') }}</td>
                                    <td style="padding: 14px 24px; font-weight: 700; color: #0f172a;">Rp {{ number_format($contract->grand_total, 0, ',', '.') }}</td>
                                    <td style="padding: 14px 24px; text-align: right;">
                                        <span style="background: #0f172a; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 700;">{{ strtoupper($contract->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 36px 24px; text-align: center; color: #64748b;">
                                        Belum ada kontrak SPK yang diterbitkan.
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