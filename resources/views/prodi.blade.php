@extends('layouts.app')

{{-- NOTIFIKASI SUCCESS --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- NOTIFIKASI ERROR --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@section('content')
<div class="container">
    <div class="mt-4">
        
        <!-- Judul dengan animasi fade-down -->
        <h1 data-aos="fade-down">Program Studi</h1>
        <hr data-aos="fade-down">
        
        <!-- Tombol Tambah Data dengan animasi zoom-in -->
        <a href="{{ route('prodi.tambah') }}" class="btn btn-success btn-md mb-4"
           data-aos="zoom-in" data-aos-delay="100">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
        
        <!-- Tabel dengan animasi fade-up -->
        <table class="table table-bordered table-striped" data-aos="fade-up" data-aos-delay="200">
            <thead class="table-dark">
                <tr>
                    <th scope="col" data-aos="fade-down" data-aos-delay="300">No.</th>
                    <th scope="col" data-aos="fade-down" data-aos-delay="400">Nama Program Studi</th>
                    <th scope="col" data-aos="fade-down" data-aos-delay="500">Fakultas</th>
                    <th scope="col" data-aos="fade-down" data-aos-delay="600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach (($prodi ?? []) as $item)
                <tr data-aos="fade-up" data-aos-delay="{{ 700 + ($no * 100) }}">
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $item->prodi_nama }}</td>
                    <td>{{ $item->fakultas_nama ?? '-' }}</td>
                    <td>
                        <!-- Tombol Edit -->
                        <a href="{{ route('prodi.ubah', $item->id) }}" class="btn btn-primary btn-sm"
                           data-aos="fade-right" data-aos-delay="{{ 800 + ($no * 100) }}">
                            Edit
                        </a>
                        
                        <!-- Tombol Hapus -->
                        <a href="{{ route('prodi.hapus', $item->id) }}" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                           data-aos="fade-left" data-aos-delay="{{ 900 + ($no * 100) }}">
                            Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Pesan jika tidak ada data -->
        @if(empty($prodi) || count($prodi) == 0)
        <div class="alert alert-info mt-3" role="alert" data-aos="fade-up" data-aos-delay="1000">
            Belum ada data Program Studi. Silakan tambah data terlebih dahulu.
        </div>
        @endif
        
    </div> 
</div>
@endsection