<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Procurement System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* Navbar */
        .header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar {
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            font-weight: 800;
            font-size: 1.1rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-badge {
            background: #0f172a;
            color: #ffffff;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border-bottom: 3px solid #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn-text {
            color: #0f172a;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 14px;
        }
        .btn-nav {
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 9px 18px;
            border-radius: 8px;
        }

        /* Main Container */
        .container {
            flex: 1;
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            justify-content: flex-start;
        }

        /* Hero 2 Kolom */
        .hero {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
            aalign-items: start;
        }
        .pill {
            display: inline-block;
            background: #e0f2fe;
            color: #0284c7;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 6px;
            margin-bottom: 14px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        h1 {
            font-size: clamp(2rem, 3.8vw, 2.75rem);
            font-weight: 800;
            line-height: 1.08;
            color: #0f172a;
            margin-bottom: 10px;
        }
        h1 span { color: #0284c7; }
        .subtitle {
            font-size: 1rem;
            line-height: 1.5;
            color: #475569;
            margin-bottom: 16px;
            max-width: 500px;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .btn-primary {
            background: #0284c7;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.92rem;
        }
        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.92rem;
        }

        /* Kartu Ringkasan Kanan (Slate Navy) */
        .summary-card {
            background: #0f172a;
            color: #ffffff;
            border-top: 4px solid #0284c7;
            border-radius: 12px;
            padding: 28px;
        }
        .summary-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #bae6fd;
            margin-bottom: 18px;
        }
        .step-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .step-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding-bottom: 14px;
            border-bottom: 1px solid #1e293b;
        }
        .step-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .step-num {
            background: #0284c7;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 800;
            min-width: 26px;
            height: 26px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 2px;
        }
        .step-text strong {
            display: block;
            font-size: 0.95rem;
            color: #ffffff;
            margin-bottom: 2px;
        }
        .step-text span {
            font-size: 0.83rem;
            color: #cbd5e1;
            line-height: 1.45;
        }

        /* 3 Kartu Fitur Bawah (Senada dengan Dashboard) */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #0284c7;
            border-radius: 10px;
            padding: 20px;
        }
        .card h3 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .card p {
            font-size: 0.85rem;
            color: #64748b;
            line-height: 1.55;
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            padding: 16px 24px;
            font-size: 0.8rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="{{ url('/') }}" class="brand">
                <div class="brand-badge">EP</div>
                <span>E-Procurement</span>
            </a>
            <div class="nav-links">
                @guest
                    <a href="{{ route('login') }}" class="btn-text">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-nav">Daftar</a>
                    @endif
                @endguest
            </div>
        </nav>
    </header>

    <main class="container">
        <section class="hero">
            <div>
                <h1>Kelola Pengadaan Lebih <span>Cepat & Transparan</span></h1>
                <p class="subtitle">
                    Platform terintegrasi untuk publikasi paket tender, pengajuan penawaran vendor, evaluasi skor otomatis, hingga penerbitan kontrak SPK beserta perhitungan PPN 11%.
                </p>
                <div class="actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">Masuk ke Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang &rarr;</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-secondary">Daftar Akun</a>
                        @endif
                    @endauth
                </div>
            </div>

            <aside class="summary-card">
                <div class="summary-title">Alur Kerja Pengadaan</div>
                <div class="step-list">
                    <div class="step-item">
                        <div class="step-num">1</div>
                        <div class="step-text">
                            <strong>Publikasi Paket Tender</strong>
                            <span>Buyer membuka paket pengadaan lengkap dengan pagu anggaran dan batas waktu.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">2</div>
                        <div class="step-text">
                            <strong>Pengajuan & Evaluasi Skor</strong>
                            <span>Vendor mengirim penawaran, lalu sistem meranking otomatis dengan metode Best Value atau Lowest Price.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">3</div>
                        <div class="step-text">
                            <strong>Penerbitan Kontrak SPK</strong>
                            <span>Nomor kontrak dan total nilai termasuk PPN 11% tercatat rapi pada menu laporan.</span>
                        </div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="grid-3">
            <div class="card">
                <h3>Akses Multi-Role</h3>
                <p>Pemisahan hak akses jelas antara Admin Verifikator, Staff Pengadaan (Buyer), dan Vendor rekanan.</p>
            </div>
            <div class="card">
                <h3>Evaluasi Skor Otomatis</h3>
                <p>Perhitungan peringkat penawaran vendor dilakukan objektif menggunakan arsitektur Polymorphism PBO.</p>
            </div>
            <div class="card">
                <h3>Rekap SPK & PPN 11%</h3>
                <p>Laporan kontrak terpusat yang siap dicetak atau disimpan dalam format PDF kapan saja.</p>
            </div>
        </section>
    </main>

    <footer>
        &copy; 2026 E-Procurement System &middot; Iga Maharani (2025606601085)
    </footer>
</body>
</html>