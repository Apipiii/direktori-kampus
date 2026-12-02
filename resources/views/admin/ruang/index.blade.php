@extends('layouts.app')

@section('title', 'Kelola Ruangan')

@section('content')
<section class="admin-wrap container">
    <div class="admin-heading">
        <div>
            <div class="eyebrow">PANEL PENGELOLA</div>
            <h1>Data ruangan</h1>
            <p>Kelola informasi ruang kuliah dan fasilitas kampus.</p>
        </div>
        <a href="{{ route('admin.ruang.create') }}" class="primary-button">+ Tambah ruang</a>
    </div>

    @if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>NAMA RUANG</th>
                    <th>GEDUNG</th>
                    <th>LANTAI</th>
                    <th>KAPASITAS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ruangan as $item)
                <tr>
                    <td><b>#{{ $item->kode_ruang }}</b></td>
                    <td>{{ $item->nama_ruang }}</td>
                    <td>{{ $item->gedung->nama_gedung }}</td>
                    <td>{{ $item->lantai }}</td>
                    <td>{{ $item->kapasitas }} orang</td>

                    <td class="action-cell">
                        <div class="action-buttons">

                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.ruang.edit', $item->id) }}" class="action-btn edit-btn">
                                <span class="action-icon">✎</span>
                                <span>Edit</span>
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.ruang.destroy', $item->id) }}" method="POST"
                                class="delete-form">

                                @csrf
                                @method('DELETE')

                                <button type="button" class="action-btn delete-btn" onclick="confirmDelete(this)">

                                    <span class="action-icon">♲</span>
                                    <span>Hapus</span>

                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty">Belum ada data ruangan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection