<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">Paket Pengadaan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">Kelola dan pantau seluruh paket tender barang dan jasa.</p>
            </div>
            @if(Auth::user()->role === 'buyer')
                <a href="{{ route('procurements.create') }}" style="background: #0284c7; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; text-decoration: none;">
                    + Buat Paket Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div style="background: #f8fafc; min-height: calc(100vh - 130px); padding: 32px 16px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">

            @if(session('success'))
                <div style="background: #ffffff; border: 1px solid #bae6fd; border-left: 4px solid #0284c7; color: #0f172a; padding: 12px 18px; border-radius: 8px; font-size: 0.875rem; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Bar Pencarian & Filter -->
            <form method="GET" action="{{ route('procurements.index') }}" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 20px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul paket pengadaan..." style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 14px; min-width: 260px; font-size: 0.875rem; color: #0f172a; outline: none;">
                <select name="status" style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 34px 8px 14px; font-size: 0.875rem; color: #0f172a; background-color: #ffffff; outline: none;">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>OPEN</option>
                    <option value="awarded" {{ request('status') === 'awarded' ? 'selected' : '' }}>AWARDED</option>
                </select>
                <button type="submit" style="background: #0f172a; color: #ffffff; padding: 8px 18px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer;">
                    Cari / Filter
                </button>
                <a href="{{ route('procurements.index') }}" style="color: #64748b; font-size: 0.85rem; font-weight: 600; text-decoration: none; padding: 0 6px;">
                    Reset
                </a>
            </form>

            <!-- Tabel Daftar Paket -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Daftar Paket Tender</h3>
                    <span style="font-size: 0.8rem; color: #64748b;">Total: {{ $procurements->count() }} Paket</span>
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
                            @forelse($procurements as $item)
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
                                        <a href="{{ route('procurements.show', $item) }}" style="color: #0284c7; font-weight: 600; font-size: 0.85rem; text-decoration: none;">Detail & Penawaran &rarr;</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 36px 24px; text-align: center; color: #64748b;">
                                        Data pengadaan tidak ditemukan.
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
