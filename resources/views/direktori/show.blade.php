@extends('layouts.app')

@section('title', $ruang->nama_ruang)

@section('content')
<section class="detail-wrap container">
    <a href="{{ route('direktori.index') }}" class="back-link">← Kembali ke direktori</a>
    <div class="detail-card">
        <div class="detail-main">
            <span class="tag">INFORMASI RUANG</span>
            <div class="detail-code">#{{ $ruang->kode_ruang }}</div>
            <h1>{{ $ruang->nama_ruang }}</h1>
            <p class="detail-intro">Berikut informasi lokasi dan fasilitas ruang yang dapat digunakan sebagai panduan saat berada di lingkungan kampus.</p>
            <div class="detail-facts">
                <div><small>GEDUNG</small><strong>{{ $ruang->gedung->nama_gedung }}</strong></div>
                <div><small>LANTAI</small><strong>{{ $ruang->lantai }}</strong></div>
                <div><small>KAPASITAS</small><strong>{{ $ruang->kapasitas }} orang</strong></div>
            </div>
            <div class="detail-facility">
                <small>FASILITAS RUANG</small>
                <p>{{ $ruang->fasilitas ?: 'Informasi fasilitas belum tersedia.' }}</p>
            </div>
        </div>
        <aside class="detail-aside">
            <div class="location-symbol">⌖</div>
            <span>LOKASI RUANG</span>
            <h3>{{ $ruang->gedung->nama_gedung }}</h3>
            <p>Lantai {{ $ruang->lantai }}</p>
            <div class="aside-rule"></div>
            <small>Tips: perhatikan kode ruang pada papan petunjuk gedung untuk memastikan lokasi.</small>
        </aside>
    </div>
</section>
@endsection
