@extends('layouts.app')

@section('title', 'Dashboard - TBM Bale Aksara')
@section('page_title', 'Beranda')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Beranda</li>
@endsection

@section('content')

{{-- =========================================================
     HERO BANNER
     ========================================================= --}}
<div class="tbm-hero mb-4">
    <div class="tbm-hero__glow"></div>
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 gap-sm-4">
        <div class="tbm-hero__logo-wrap">
            <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo TBM Bale Aksara" class="tbm-hero__logo">
        </div>
        <div>
            <p class="tbm-hero__label mb-1">Sistem Informasi</p>
            <h1 class="tbm-hero__title mb-1">Taman Baca Masyarakat<br><span>Bale Aksara</span></h1>
            <p class="tbm-hero__sub mb-0">Yayasan Madania Universal Nusantara &mdash; Membuka Jendela Dunia, Mencerdaskan Bangsa</p>
        </div>
    </div>
    {{-- Quick-action chips --}}
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('borrowings.create') }}" class="tbm-chip tbm-chip--primary">
            <i class="fa-solid fa-book-open-reader"></i> Peminjaman Baru
        </a>
        <a href="{{ route('returns.create') }}" class="tbm-chip tbm-chip--outline">
            <i class="fa-solid fa-rotate-left"></i> Pengembalian
        </a>
        <a href="{{ route('books.index') }}" class="tbm-chip tbm-chip--outline">
            <i class="fa-solid fa-magnifying-glass"></i> Cari Buku
        </a>
        <a href="{{ route('reports.index') }}" class="tbm-chip tbm-chip--outline">
            <i class="fa-solid fa-chart-bar"></i> Laporan & Statistik
        </a>
    </div>
</div>

@if($dueReminders->isNotEmpty())
<section class="card border-0 shadow-sm mb-4" aria-labelledby="dueReminderTitle">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1" id="dueReminderTitle"><i class="fa-solid fa-bell text-warning me-2"></i>Pengingat pengembalian</h2>
                <p class="small text-secondary mb-0">Buku yang jatuh tempo dalam 2 hari atau sudah terlambat.</p>
            </div>
            <a href="{{ route('borrowings.index', ['status' => 'Terlambat']) }}" class="btn btn-outline-success btn-sm">Kelola peminjaman</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($dueReminders as $detail)
                        @php $isOverdue = \Carbon\Carbon::parse($detail->borrowing->tanggal_jatuh_tempo)->isBefore(today()); @endphp
                        <tr>
                            <td>{{ $detail->borrowing->member->nama ?? 'Anggota dihapus' }}</td>
                            <td>{{ $detail->bookCopy->book->judul ?? 'Buku dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($detail->borrowing->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                            <td><span class="badge {{ $isOverdue ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $isOverdue ? 'Terlambat' : 'Segera jatuh tempo' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

{{-- =========================================================
     BENTO ROW 1 — Sejarah + Informasi Operasional
     ========================================================= --}}
<div class="row g-3 mb-3">

    {{-- Card Sejarah (wide) --}}
    <div class="col-12 col-lg-8">
        <div class="card border-0 h-100 tbm-card-sejarah">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="icon-circle-badge"><i class="fa-solid fa-landmark"></i></span>
                    <h5 class="fw-bold mb-0" style="color: var(--primary-dark);">Tentang TBM Bale Aksara</h5>
                </div>
                <p class="text-secondary mb-2" style="line-height:1.75; font-size:.875rem; text-align:justify;">
                    <strong class="text-dark">Taman Baca Masyarakat (TBM) Bale Aksara</strong> didirikan di bawah naungan
                    <strong class="text-dark">Yayasan Madania Universal Nusantara (MUN)</strong> sebagai wujud nyata
                    kepedulian terhadap rendahnya minat baca dan terbatasnya akses buku bagi masyarakat umum,
                    khususnya anak-anak di lingkungan sekitar.
                </p>
                <p class="text-secondary mb-0" style="line-height:1.75; font-size:.875rem; text-align:justify;">
                    Berawal dari koleksi buku sederhana yang dirawat secara swadaya, TBM Bale Aksara kini terus berkembang
                    menjadi ruang belajar terbuka yang menyediakan ribuan judul buku bermutu secara <em>gratis</em>. 
                    Dalam perkembangannya, kami juga berkolaborasi dengan <strong class="text-dark">mahasiswa UIN Prof. K.H. Saifuddin Zuhri (Kelompok 143 Angkatan 58)</strong> dalam rangka menyelenggarakan berbagai program unggulan kreatif untuk meningkatkan literasi membaca di kalangan masyarakat.
                    Kami percaya bahwa setiap buku yang terbuka adalah satu pintu ilmu yang tidak pernah menutup.
                </p>
            </div>
        </div>
    </div>

    {{-- Card Informasi Operasional (narrow) --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 h-100 tbm-card-ops text-white">
            <div class="tbm-card-ops__icon-bg"><i class="fa-solid fa-school"></i></div>
            <div class="card-body p-4 position-relative">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="icon-circle-badge-light"><i class="fa-solid fa-circle-info"></i></span>
                    <h6 class="fw-bold mb-0 text-white">Informasi Operasional</h6>
                </div>
                <div class="d-flex flex-column gap-3" style="font-size:.8rem;">
                    <div class="d-flex align-items-start gap-3 border-bottom border-white border-opacity-15 pb-3">
                        <span class="icon-circle-badge-light flex-shrink-0" style="width:28px;height:28px;font-size:.75rem;">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <div>
                            <span class="d-block text-white text-opacity-70 mb-1" style="font-size:.72rem;">ALAMAT</span>
                            <strong>Dusun Sukasirna RT/RW 005/003 Desa Bungur Raya Kecamatan Langkaplancar Kabupaten Pangandaran.</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 border-bottom border-white border-opacity-15 pb-3">
                        <span class="icon-circle-badge-light flex-shrink-0" style="width:28px;height:28px;font-size:.75rem;">
                            <i class="fa-solid fa-clock"></i>
                        </span>
                        <div>
                            <span class="d-block text-white text-opacity-70 mb-1" style="font-size:.72rem;">JAM BUKA</span>
                            <strong>Senin – Jumat:</strong> <span class="d-block text-white text-opacity-85">08.00 – 16.00 WIB</span>
                            <strong>Sabtu:</strong> <span class="d-block text-white text-opacity-85">09.00 – 14.00 WIB</span>
                            <span class="d-block text-white text-opacity-50 mt-1" style="font-size:.7rem;">(Minggu & Hari Libur Nasional: Tutup)</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 border-bottom border-white border-opacity-15 pb-3">
                        <span class="icon-circle-badge-light flex-shrink-0" style="width:28px;height:28px;font-size:.75rem;">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <div>
                            <span class="d-block text-white text-opacity-70 mb-1" style="font-size:.72rem;">KONTAK</span>
                            <strong>082295291118</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="icon-circle-badge-light flex-shrink-0" style="width:28px;height:28px;font-size:.75rem;">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <div>
                            <span class="d-block text-white text-opacity-70 mb-1" style="font-size:.72rem;">EMAIL</span>
                            <strong>tbm.baleaksara@gmail.com</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =========================================================
     BENTO ROW 2 — Visi + Misi & Tujuan
     ========================================================= --}}
<div class="row g-3 mb-3">
    {{-- Visi --}}
    <div class="col-12 col-md-5">
        <div class="visi-misi-card h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="icon-circle-badge"><i class="fa-solid fa-eye"></i></span>
                <h6 class="fw-bold mb-0" style="color:var(--primary-dark); font-size:1rem;">Visi TBM Bale Aksara</h6>
            </div>
            <p class="mb-0 text-secondary" style="line-height:1.7; font-size:.875rem; text-align:justify;">
                Membangun peradaban literasi yang <strong>religius, cerdas, dan berkemajuan</strong>.
            </p>
        </div>
    </div>
    {{-- Misi & Tujuan --}}
    <div class="col-12 col-md-7">
        <div class="visi-misi-card h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="icon-circle-badge"><i class="fa-solid fa-list-check"></i></span>
                <h6 class="fw-bold mb-0" style="color:var(--primary-dark); font-size:1rem;">Misi TBM Bale Aksara</h6>
            </div>
            <ul class="mb-0 text-secondary ps-3" style="line-height:1.8; font-size:.85rem;">
                <li>Menyediakan akses terhadap sumber bacaan dan informasi yang berkualitas, inklusif, dan mudah dijangkau.</li>
                <li>Menyediakan ruang berkolaborasi, inovatif, dan pemberdayaan.</li>
                <li>Menciptakan lingkungan belajar yang aman, nyaman, dan menyenangkan.</li>
                <li>Mendorong lahirnya generasi yang gemar membaca, berpikir kritis, dan kreatif.</li>
                <li>Menumbuhkan budaya membaca dan belajar di kalangan masyarakat.</li>
            </ul>
        </div>
    </div>
</div>

{{-- =========================================================
     PROGRAM UNGGULAN
     ========================================================= --}}
<div class="mb-3">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="icon-circle-badge"><i class="fa-solid fa-star"></i></span>
        <h6 class="fw-bold mb-0" style="color:var(--primary-dark); font-size:1rem;">Program Unggulan TBM Bale Aksara</h6>
    </div>
    <div class="row g-3">
        {{-- Program 1 --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 tbm-program-card h-100">
                <div class="card-body p-4">
                    <div class="tbm-program-card__icon mb-3">
                        <i class="fa-solid fa-pen-nib"></i>
                    </div>
                    <span class="badge tbm-program-card__badge mb-2">Workshop Kreatif</span>
                    <h6 class="fw-bold text-dark mb-2">Pelatihan Kepenulisan</h6>
                    <p class="text-secondary mb-0" style="font-size:.82rem; line-height:1.65;">
                        Membekali masyarakat, khususnya anak-anak dan remaja, dengan keterampilan menulis kreatif, menyusun cerita, serta menuangkan ide secara terstruktur untuk mengasah kreativitas dan literasi aktif.
                    </p>
                </div>
            </div>
        </div>
        {{-- Program 2 --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 tbm-program-card h-100">
                <div class="card-body p-4">
                    <div class="tbm-program-card__icon mb-3">
                        <i class="fa-solid fa-film"></i>
                    </div>
                    <span class="badge tbm-program-card__badge mb-2">Apresiasi & Diskusi</span>
                    <h6 class="fw-bold text-dark mb-2">Bedah Film Edukatif</h6>
                    <p class="text-secondary mb-0" style="font-size:.82rem; line-height:1.65;">
                        Menggunakan media audio-visual yang menarik melalui pemutaran film-film mendidik, dilanjutkan dengan diskusi santai guna melatih pola berpikir kritis, analitis, dan empati sosial sejak dini.
                    </p>
                </div>
            </div>
        </div>
        {{-- Program 3 --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 tbm-program-card h-100">
                <div class="card-body p-4">
                    <div class="tbm-program-card__icon mb-3">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <span class="badge tbm-program-card__badge mb-2">Aksi Literasi</span>
                    <h6 class="fw-bold text-dark mb-2">Donasi Buku & Bahan Bacaan</h6>
                    <p class="text-secondary mb-0" style="font-size:.82rem; line-height:1.65;">
                        Kampanye pengumpulan buku serta bahan bacaan berkualitas dari para donatur dan masyarakat umum, untuk disortir, dikatalogkan, dan disajikan guna memperkaya wawasan pengunjung TBM.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =========================================================
     ROW 3 — Pengelola + CTA Donasi
     ========================================================= --}}
<div class="row g-3 mb-3">
    {{-- CTA Donasi & Kolaborasi --}}
    <div class="col-12">
        <div class="card border-0 h-100 tbm-cta">
            <div class="tbm-cta__bg-text">LITERASI</div>
            <div class="card-body p-4 d-flex flex-column justify-content-between position-relative" style="z-index:1;">
                <div>
                    <span class="badge bg-white text-success fw-bold mb-3" style="font-size:.72rem; letter-spacing:.04em;">
                        <i class="fa-solid fa-heart me-1 text-danger"></i>BERGABUNG BERSAMA KAMI
                    </span>
                    <h5 class="fw-bold text-white mb-2" style="font-size:1.25rem; line-height:1.4;">
                        Satu Buku yang Kamu Donasikan<br>Bisa Mengubah Satu Kehidupan.
                    </h5>
                    <p class="mb-4" style="color:rgba(255,255,255,.8); font-size:.85rem; line-height:1.65;">
                        TBM Bale Aksara membuka kesempatan bagi siapa saja — individu, komunitas, maupun institusi — untuk
                        berkolaborasi dalam gerakan literasi ini. Donasikan buku layak baca Anda, jadilah relawan, atau
                        ajak lebih banyak orang untuk mengenal dan memanfaatkan ruang baca bersama ini.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="d-flex align-items-center gap-2 p-3 rounded-3" style="background:rgba(255,255,255,.12); flex:1; min-width:160px;">
                        <i class="fa-solid fa-book fa-lg text-white text-opacity-90"></i>
                        <div>
                            <span class="d-block text-white fw-bold" style="font-size:.8rem;">Donasi Buku</span>
                            <span style="color:rgba(255,255,255,.65);font-size:.72rem;">Datang langsung ke TBM</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 p-3 rounded-3" style="background:rgba(255,255,255,.12); flex:1; min-width:160px;">
                        <i class="fa-solid fa-hands-holding-child fa-lg text-white text-opacity-90"></i>
                        <div>
                            <span class="d-block text-white fw-bold" style="font-size:.8rem;">Jadi Relawan</span>
                            <span style="color:rgba(255,255,255,.65);font-size:.72rem;">Hubungi kami via WA/email</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 p-3 rounded-3" style="background:rgba(255,255,255,.12); flex:1; min-width:160px;">
                        <i class="fa-solid fa-handshake fa-lg text-white text-opacity-90"></i>
                        <div>
                            <span class="d-block text-white fw-bold" style="font-size:.8rem;">Kolaborasi</span>
                            <span style="color:rgba(255,255,255,.65);font-size:.72rem;">Program bersama instansi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
/* ========= HERO BANNER ========= */
.tbm-hero {
    position: relative;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 55%, #22c55e 100%);
    border-radius: var(--radius-lg);
    padding: 2rem 2.25rem 2rem;
    overflow: hidden;
    color: #fff;
    box-shadow: 0 8px 32px rgba(15,92,44,.25);
}
.tbm-hero__glow {
    position: absolute;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(74,222,128,.25) 0%, transparent 70%);
    top: -80px; right: -60px;
    pointer-events: none;
}
.tbm-hero__logo-wrap {
    width: 80px; height: 80px;
    background: #ffffff;
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 8px 24px rgba(12, 74, 38, 0.18);
    border: none;
    padding: 6px;
    transition: transform 0.3s ease;
}
.tbm-hero__logo-wrap:hover {
    transform: scale(1.05);
}
.tbm-hero__logo { max-width: 100%; max-height: 100%; object-fit: contain; }
.tbm-hero__label {
    font-size: .72rem; font-weight: 600; letter-spacing: .1em;
    color: rgba(255,255,255,.7); text-transform: uppercase;
}
.tbm-hero__title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 800; line-height: 1.2;
    color: #fff;
}
.tbm-hero__title span { color: #bbf7d0; }
.tbm-hero__sub { font-size: .85rem; color: rgba(255,255,255,.75); }

/* Quick chips */
.tbm-chip {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .45rem 1rem; border-radius: 999px;
    font-size: .8rem; font-weight: 600;
    text-decoration: none; transition: transform .18s, box-shadow .18s;
}
.tbm-chip:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,.15); }
.tbm-chip--primary {
    background: #fff; color: var(--primary-dark);
}
.tbm-chip--outline {
    background: rgba(255,255,255,.15); color: #fff;
    border: 1.5px solid rgba(255,255,255,.35);
    backdrop-filter: blur(4px);
}
.tbm-chip--outline:hover { background: rgba(255,255,255,.25); color: #fff; }

/* ========= SEJARAH CARD ========= */
.tbm-card-sejarah {
    position: relative; overflow: hidden;
    background: #fff;
}
.tbm-card-sejarah__watermark {
    position: absolute; right: -1.5rem; bottom: -2.5rem;
    font-size: 11rem; color: var(--primary-lighter);
    pointer-events: none; line-height: 1;
    transform: rotate(-12deg);
}

/* ========= OPERASIONAL CARD ========= */
.tbm-card-ops {
    background: linear-gradient(145deg, var(--primary-dark) 0%, var(--primary) 100%);
    position: relative; overflow: hidden;
}
.tbm-card-ops__icon-bg {
    position: absolute; right: -1rem; bottom: -1.5rem;
    font-size: 7rem; color: rgba(255,255,255,.07);
    pointer-events: none;
}

/* ========= PROGRAM CARDS ========= */
.tbm-program-card {
    border-radius: var(--radius-lg) !important;
    transition: transform .22s ease, box-shadow .22s ease;
}
.tbm-program-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(21,128,61,.14) !important;
}
.tbm-program-card__icon {
    width: 52px; height: 52px;
    background: var(--primary-lighter);
    color: var(--primary);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
}
.tbm-program-card__badge {
    background: var(--primary-lighter);
    color: var(--primary-dark);
    font-size: .7rem; letter-spacing: .04em;
}

/* ========= CTA CARD ========= */
.tbm-cta {
    background: linear-gradient(135deg, #14532d 0%, var(--primary) 60%, #22c55e 100%);
    position: relative; overflow: hidden;
    border-radius: var(--radius-lg) !important;
}
.tbm-cta__bg-text {
    position: absolute;
    font-size: 7rem; font-weight: 900;
    color: rgba(255,255,255,.05);
    top: 50%; right: -0.5rem;
    transform: translateY(-50%);
    pointer-events: none;
    letter-spacing: -.02em;
    user-select: none;
}
</style>
@endsection
