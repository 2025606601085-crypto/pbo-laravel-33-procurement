<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">Dashboard</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">{{ Auth::user()->name }} &middot; {{ strtoupper(Auth::user()->role) }}</p>
            </div>
            @if(Auth::user()->role === 'buyer')
                <a href="{{ route('procurements.create') }}" style="background: #0284c7; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; text-decoration: none;">
                    + Buat Paket Baru
                </a>
            @endif
        </div>
    </x-slot>

    @php
        $totalPaket = \App\Models\Procurement::count();
        $tenderAktif = \App\Models\Procurement::where('status', 'open')->count();
        $vendorVerified = \App\Models\Vendor::where('status', 'verified')->count();
        $totalKontrak = \App\Models\Contract::count();
        $totalNilaiKontrak = \App\Models\Contract::sum('grand_total');
        $paketTerbaru = \App\Models\Procurement::latest()->take(5)->get();
    @endphp

    <div style="background: #f8fafc; min-height: calc(100vh - 130px); padding: 32px 16px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

            <!-- 4 KPI Cards (3 Warna: Putih, Navy, Sky Blue) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Total Paket</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ $totalPaket }}</div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Tender Aktif</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ $tenderAktif }}</div>
                </div>

                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Vendor Terverifikasi</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ $vendorVerified }}</div>
                </div>

                <div style="background: #0f172a; border: 1px solid #0f172a; border-top: 3px solid #0284c7; border-radius: 10px; padding: 20px;">
                    <div style="font-size: 0.78rem; font-weight: 600; color: #bae6fd; text-transform: uppercase; letter-spacing: 0.04em;">Kontrak SPK</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #ffffff; margin-top: 6px;">{{ $totalKontrak }}</div>
                    <div style="font-size: 0.78rem; color: #cbd5e1; margin-top: 2px;">Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Tabel Paket Terbaru -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Paket Pengadaan Terbaru</h3>
                    <a href="{{ route('procurements.index') }}" style="font-size: 0.85rem; font-weight: 600; color: #0284c7; text-decoration: none;">Lihat Semua &rarr;</a>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                        <thead>
                            <tr style="background: #f8fafc; color: #475569; text-align: left;">
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Judul Paket</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Pagu Anggaran</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Batas Waktu</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Status</th>
                                <th style="padding: 12px 24px; border-bottom: 1px solid #e2e8f0; font-weight: 600; text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paketTerbaru as $item)
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 14px 24px; font-weight: 600; color: #0f172a;">{{ $item->title }}</td>
                                    <td style="padding: 14px 24px; color: #334155;">Rp {{ number_format($item->budget, 0, ',', '.') }}</td>
                                    <td style="padding: 14px 24px; color: #64748b;">{{ $item->deadline }}</td>
                                    <td style="padding: 14px 24px;">
                                        @if($item->status === 'open')
                                            <span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 700;">OPEN</span>
                                        @else
                                            <span style="background: #0f172a; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 700;">{{ strtoupper($item->status) }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 14px 24px; text-align: right;">
                                        <a href="{{ route('procurements.show', $item) }}" style="color: #0284c7; font-weight: 600; font-size: 0.85rem; text-decoration: none;">Detail &rarr;</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 28px; text-align: center; color: #64748b;">Belum ada paket pengadaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>