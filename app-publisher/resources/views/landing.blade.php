<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $app->name }} - Aplikasi Pengaduan Masyarakat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto;
            background: #8DB7CC
            color: #0f172a;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 24px;
        }
        .hero {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 60px;
            align-items: center;
        }
        h1 {
            font-size: 56px;
            line-height: 1.05;
            margin: 0;
        }
        h1 span { color: #06b6d4; }
        .desc {
            margin: 20px 0 28px;
            font-size: 17px;
            color: #475569;
            max-width: 520px;
            line-height: 1.6;
        }
        .btn {
            padding: 14px 22px;
            border-radius: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-primary { background: #06b6d4; color: white; }
        .btn-outline {
            background: white;
            border: 1px solid #e2e8f0;
            color: #0f172a;
        }
        .badge {
            display: inline-flex;
            gap: 8px;
            padding: 10px 16px;
            background: #ecfdf5;
            border-radius: 999px;
            color: #16a34a;
            font-weight: 700;
            margin-top: 18px;
        }
        .mockup {
            background: linear-gradient(180deg, #2dd4bf, #06b6d4);
            border-radius: 28px;
            height: 460px;
            padding: 28px;
            color: white;
            position: relative;
        }
        .mockup-card {
            background: rgba(255,255,255,.2);
            padding: 14px;
            border-radius: 16px;
            margin-top: 12px;
            font-weight: 600;
        }
        .floating {
            position: absolute;
            background: white;
            color: #0f172a;
            padding: 10px 14px;
            border-radius: 14px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
        }
        .floating.top { top: 20px; left: 20px; }
        .floating.bottom { bottom: 40px; right: 20px; }

        .stats {
            margin-top: 80px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .stat {
            background: white;
            padding: 26px;
            border-radius: 20px;
            display: flex;
            gap: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,.06);
        }
        .icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 22px;
        }
        .blue { background: #ecfeff; color: #0891b2; }
        .orange { background: #fff7ed; color: #ea580c; }
        .green { background: #ecfdf5; color: #16a34a; }

        .review-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(0,0,0,.06);
        }

        footer {
            margin-top: 120px;
            background: #0f172a;
            color: #cbd5f5;
        }
        .footer-container {
            max-width: 1200px;
            margin: auto;
            padding: 60px 24px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 40px;
        }
        footer h4 {
            color: white;
            margin-bottom: 14px;
        }
        footer p, footer li {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.7;
        }
        footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        @media(max-width:900px){
            .hero { grid-template-columns:1fr; }
            h1 { font-size:44px; }
            .stats { grid-template-columns:1fr; }
            section div[style*="grid-template-columns"]{
                grid-template-columns:1fr!important;
            }
            .footer-container { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- HERO -->
    <section class="hero">
        <div>
            <h1>Aplikasi <span>Lapor.in</span></h1>
            <p class="desc">
                Lapor.in adalah aplikasi Android yang membantu masyarakat menyampaikan laporan
                kepada petugas desa secara <b>terstruktur, transparan, dan efisien</b>.
                Dengan sistem pelacakan laporan dan prioritas aduan, komunikasi antara warga dan
                perangkat desa menjadi lebih cepat dan terpercaya.
            </p>

            <div style="display:flex; gap:14px; flex-wrap:wrap">
                <a href="/download/{{ $app->slug }}" class="btn btn-primary">
                    ⬇ Download APK {{ $app->apk_version }}
                </a>
                <a href="/ratings" class="btn btn-outline">
                    ⭐ Kasih Rating
                </a>
            </div>

            <div class="badge">🤖 Hanya tersedia untuk Android</div>
        </div>

        <div class="mockup">
            <div class="floating top">✔ Aman & Terpercaya</div>
            <h3 style="margin-top:120px">Lapor.in</h3>
            <p>Aplikasi Pengaduan Masyarakat Desa</p>
            <div class="mockup-card">📝 Buat Laporan dengan Foto & Lokasi</div>
            <div class="mockup-card">🔄 Pantau Status Laporan</div>
            <div class="mockup-card">🚨 Prioritas Laporan Darurat</div>
            <div class="floating bottom">⭐ Rating {{ $avgRating }}</div>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="stats">
        <div class="stat">
            <div class="icon blue">📄</div>
            <div>
                <b style="font-size:26px">{{ $downloads }}+</b><br>
                Download
            </div>
        </div>
        <div class="stat">
            <div class="icon orange">⭐</div>
            <div>
                <b style="font-size:26px">{{ $avgRating }}</b><br>
                Penilaian Pengguna
            </div>
        </div>
        <div class="stat">
            <div class="icon green">🕒</div>
            <div>
                <b style="font-size:26px">24/7</b><br>
                Sistem Aktif
            </div>
        </div>
    </section>

    <!-- FITUR UNGGULAN -->
    <section style="margin-top:100px">
        <h2 style="font-size:38px;text-align:center">Fitur Unggulan</h2>
        <p style="text-align:center;color:#64748b">
            Berbagai fitur untuk memudahkan masyarakat dan perangkat desa
        </p>

        <div style="margin-top:40px;display:grid;grid-template-columns:repeat(3,1fr);gap:26px">
            <div class="stat"><div class="icon blue">📝</div>Buat laporan lengkap dengan foto & lokasi</div>
            <div class="stat"><div class="icon green">🔄</div>Pelacakan status laporan real-time</div>
            <div class="stat"><div class="icon orange">🚨</div>Prioritas laporan darurat</div>
            <div class="stat"><div class="icon blue">🔔</div>Notifikasi otomatis status laporan</div>
            <div class="stat"><div class="icon green">🧑‍💼</div>Panel admin RT/RW & desa</div>
            <div class="stat"><div class="icon orange">👥</div>Multi peran pengguna</div>
        </div>
    </section>

    <!-- RATING & ULASAN -->
    <section style="margin-top:120px">
        <h2 style="font-size:38px">Rating & Ulasan</h2>
        <p style="color:#64748b">Apa kata pengguna tentang aplikasi Lapor.in?</p>

        <div style="margin-top:30px;display:grid;grid-template-columns:1fr 1.5fr;gap:50px">
            <div style="background:#06b6d4;color:white;padding:26px;border-radius:20px">
                <div style="font-size:48px;font-weight:800">{{ $avgRating }}</div>
                ⭐⭐⭐⭐⭐<br>
                {{ $reviewsCount }} ulasan
            </div>

            <div style="display:grid;gap:14px">
                @for($i=5;$i>=1;$i--)
                    @php
                        $total = max($reviewsCount,1);
                        $percent = ($ratingBars[$i] ?? 0) / $total * 100;
                    @endphp
                    <div style="display:flex;align-items:center;gap:12px">
                        <div>{{ $i }}</div>
                        <div style="flex:1;background:#e5e7eb;height:8px;border-radius:999px">
                            <div style="width:{{ $percent }}%;background:#06b6d4;height:100%"></div>
                        </div>
                        <div>{{ $ratingBars[$i] ?? 0 }}</div>
                    </div>
                @endfor
            </div>
        </div>

        <div style="margin-top:40px;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px">
            @foreach($reviews as $review)
                <div class="review-card">
                    <b>{{ $review->name ?? 'Anonim' }}</b><br>
                    <span style="color:#f59e0b">{{ str_repeat('⭐',$review->rating) }}</span>
                    <p style="margin-top:10px;color:#475569">{{ $review->comment }}</p>
                    <small style="color:#94a3b8">{{ $review->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    </section>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-container">
        <div>
            <h4>Lapor.in</h4>
            <p>
                Aplikasi pengaduan masyarakat berbasis Android yang membantu meningkatkan
                komunikasi dua arah antara warga dan perangkat desa secara transparan,
                cepat, dan efisien.
            </p>
        </div>

        <div>
            <h4>Tentang Project</h4>
            <ul>
                <li>Mata Kuliah: Rekayasa Interaksi</li>
                <li>Universitas Muhammadiyah Malang</li>
                <li>Tahun: 2025 / 2026</li>
            </ul>
        </div>

        <div>
            <h4>Tim Pengembang</h4>
            <ul>
                <li>M. Adriyan Maulana</li>
                <li>M. Rafly Achiyar</li>
                <li>Satria Kalkautsar Hasmen</li>
                <li>Rachmad Mauluddin</li>
                <li>Maulana Ziddan Abdillah</li>
            </ul>
        </div>
    </div>

    <div style="text-align:center;padding:20px;font-size:13px;color:#64748b">
        © {{ date('Y') }} Lapor.in — Universitas Muhammadiyah Malang
    </div>
</footer>

</body>
</html>
