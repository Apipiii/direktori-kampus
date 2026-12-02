@extends('layouts.app')

@section('title', 'Cari Ruangan')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-line"></span> PUSAT INFORMASI KAMPUS</div>
            <h1>Temukan ruangmu,<br><em>tanpa harus</em> berkeliling.</h1>
            <p class="hero-desc">Cari lokasi ruang kuliah, laboratorium, dan fasilitas kampus berdasarkan kode ruang.</p>

            <form action="{{ route('direktori.index') }}" method="GET" class="search-box">
                <span class="search-icon">⌕</span>
                <input type="number" name="kode" value="{{ $kode }}" placeholder="Masukkan kode ruang, contoh 301" min="1">
                <button type="submit">Cari ruang <span>→</span></button>
            </form>
            <div class="search-note">Contoh kode: <b>101</b>, <b>203</b>, atau <b>301</b></div>
        </div>
        <div class="hero-side">
            <div class="campus-card">
                <div class="campus-card-top"><span>DIRECTORY / 01</span><span class="live-dot">● DATA</span></div>
                <div class="campus-illustration">
                    <div class="building building-back"></div>
                    <div class="building building-front">
                        <div class="building-roof"></div>
                        <div class="window-grid">
                            @for($i = 0; $i < 12; $i++) <span></span> @endfor
                        </div>
                        <div class="building-door"></div>
                    </div>
                    <div class="ground-line"></div>
                </div>
                <div class="campus-card-bottom">
                    <div><small>RUANG TERDAFTAR</small><strong>{{ count($ruangan) }}</strong></div>
                    <div><small>GEDUNG</small><strong>{{ $gedung->count() }}</strong></div>
                    <div><small>AKSES</small><strong>24/7</strong></div>
                </div>
            </div>
            <div class="side-caption">Informasi ruang dalam satu tempat.</div>
        </div>
    </div>
</section>

<section class="section container">
    @if($sudahMencari)
        <div class="result-heading">
            <div>
                <div class="eyebrow">HASIL PENCARIAN</div>
                <h2>Kode ruang: {{ $kode }}</h2>
            </div>
            <a href="{{ route('direktori.index') }}" class="text-link">Reset pencarian ×</a>
        </div>
        @if($hasil)
            <a href="{{ route('direktori.show', $hasil) }}" class="found-card">
                <div class="found-code">{{ $hasil->kode_ruang }}</div>
                <div class="found-info">
                    <span class="tag">RUANG DITEMUKAN</span>
                    <h3>{{ $hasil->nama_ruang }}</h3>
                    <p>{{ $hasil->gedung->nama_gedung }} · Lantai {{ $hasil->lantai }} · Kapasitas {{ $hasil->kapasitas }} orang</p>
                </div>
                <span class="found-arrow">→</span>
            </a>
        @else
            <div class="empty-state"><strong>Ruang tidak ditemukan.</strong><span>Periksa kembali kode ruang yang dimasukkan.</span></div>
        @endif
    @endif

    <div class="section-heading">
        <div>
            <div class="eyebrow">JELAJAHI KAMPUS</div>
            <h2>Daftar ruangan</h2>
            <p>Seluruh ruang yang terdaftar, diurutkan berdasarkan kode ruang.</p>
        </div>
        <span class="count-label">{{ count($ruangan) }} LOKASI</span>
    </div>

    @if(count($ruangan))
        <div class="room-grid">
            @foreach($ruangan as $item)
                <a href="{{ route('direktori.show', $item) }}" class="room-card">
                    <div class="room-card-head">
                        <span class="room-code">#{{ $item->kode_ruang }}</span>
                        <span class="card-arrow">↗</span>
                    </div>
                    <h3>{{ $item->nama_ruang }}</h3>
                    <p>{{ $item->gedung->nama_gedung }}</p>
                    <div class="room-meta">
                        <span>⌂ Lantai {{ $item->lantai }}</span>
                        <span>♧ {{ $item->kapasitas }} orang</span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="empty-state"><strong>Belum ada data ruangan.</strong><span>Tambahkan data melalui menu Kelola Data.</span></div>
    @endif
</section>

<section class="building-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <div class="eyebrow">AREA KAMPUS</div>
                <h2>Gedung & fasilitas</h2>
                <p>Kenali area dan fasilitas yang tersedia di setiap gedung.</p>
            </div>
        </div>
        <div class="building-list">
            @foreach($gedung as $item)
                <article class="building-row">
                    <div class="building-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="building-info">
                        <h3>{{ $item->nama_gedung }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        <div class="facility-tags">
                            @foreach(($item->fasilitas ?? []) as $fasilitas)
                                <span>{{ $fasilitas }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="building-total"><strong>{{ $item->ruang_count }}</strong><small>RUANG</small></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
