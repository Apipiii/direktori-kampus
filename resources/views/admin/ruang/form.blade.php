@extends('layouts.app')

@section('title', $ruang->exists ? 'Ubah Ruangan' : 'Tambah Ruangan')

@section('content')
<section class="admin-wrap container form-page">
    <a href="{{ route('admin.ruang.index') }}" class="back-link">← Kembali ke data ruangan</a>
    <div class="form-panel">
        <div class="eyebrow">DATA DIREKTORI</div>
        <h1>{{ $ruang->exists ? 'Ubah informasi ruang' : 'Tambah ruang baru' }}</h1>
        <p class="form-subtitle">Isi informasi berikut sesuai kondisi ruang di kampus.</p>

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali isian:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ $ruang->exists ? route('admin.ruang.update', $ruang) : route('admin.ruang.store') }}">
            @csrf
            @if($ruang->exists) @method('PUT') @endif
            <div class="form-grid">
                <label>Kode ruang<input type="number" name="kode_ruang" min="1" value="{{ old('kode_ruang', $ruang->kode_ruang) }}" required placeholder="Contoh: 301"></label>
                <label>Nama ruang<input type="text" name="nama_ruang" value="{{ old('nama_ruang', $ruang->nama_ruang) }}" required placeholder="Contoh: Lab Pemrograman"></label>
                <label>Gedung
                    <select name="gedung_id" required>
                        <option value="">Pilih gedung</option>
                        @foreach($gedung as $item)
                            <option value="{{ $item->id }}" @selected(old('gedung_id', $ruang->gedung_id) == $item->id)>{{ $item->nama_gedung }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Lantai<input type="number" name="lantai" min="0" value="{{ old('lantai', $ruang->lantai) }}" required></label>
                <label>Kapasitas (orang)<input type="number" name="kapasitas" min="1" value="{{ old('kapasitas', $ruang->kapasitas) }}" required></label>
                <label class="full-field">Fasilitas<textarea name="fasilitas" rows="3" placeholder="Contoh: Komputer, proyektor, AC">{{ old('fasilitas', $ruang->fasilitas) }}</textarea></label>
            </div>
            <div class="form-actions"><a href="{{ route('admin.ruang.index') }}" class="cancel-button">Batal</a><button class="primary-button" type="submit">Simpan data</button></div>
        </form>
    </div>
</section>
@endsection
