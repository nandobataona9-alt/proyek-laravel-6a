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
        <h1 data-aos="fade-down">Data Fakultas</h1>
        <hr data-aos="fade-down">
        
        <!-- Tombol Tambah Data dengan animasi zoom-in -->
        <button type="button" class="btn btn-success btn-md mb-4" 
                data-bs-toggle="modal" data-bs-target="#modalTambah"
                data-aos="zoom-in" data-aos-delay="100">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </button>
        
        <!-- Tabel dengan animasi fade-up -->
        <table class="table table-bordered table-striped" data-aos="fade-up" data-aos-delay="200">
            <thead class="table-dark">
                <tr>
                    <th scope="col" data-aos="fade-down" data-aos-delay="300">No.</th>
                    <th scope="col" data-aos="fade-down" data-aos-delay="400">Nama Fakultas</th>
                    <th scope="col" data-aos="fade-down" data-aos-delay="500">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach (($fakultas ?? []) as $item)
                <tr data-aos="fade-up" data-aos-delay="{{ 600 + ($no * 100) }}">
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $item->fakultas_nama }}</td>
                    <td>
                        <!-- Tombol Edit -->
                        <button type="button" class="btn btn-primary btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEdit{{ $item->id }}"
                                data-aos="fade-right" data-aos-delay="{{ 700 + ($no * 100) }}">
                            Edit
                        </button>
                        
                        <!-- Tombol Hapus -->
                        <a href="{{ route('fakultas.hapus', $item->id) }}" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                           data-aos="fade-left" data-aos-delay="{{ 800 + ($no * 100) }}">
                            Hapus
                        </a>
                    </td>
                </tr>
                
                <!-- Modal Edit untuk setiap data -->
                <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Fakultas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('fakultas.update', $item->id) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="fakultas_nama" class="form-label">Nama Fakultas</label>
                                        <input type="text" 
                                               class="form-control @error('fakultas_nama') is-invalid @enderror" 
                                               id="fakultas_nama" 
                                               name="fakultas_nama" 
                                               value="{{ old('fakultas_nama', $item->fakultas_nama) }}"
                                               required>
                                        @error('fakultas_nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
        
        <!-- Pesan jika tidak ada data -->
        @if(empty($fakultas) || count($fakultas) == 0)
        <div class="alert alert-info mt-3" role="alert" data-aos="fade-up">
            Belum ada data Fakultas. Silakan tambah data terlebih dahulu.
        </div>
        @endif
        
    </div> 
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Fakultas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('tambahfakultas') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="fakultas_nama" class="form-label">Nama Fakultas</label>
                        <input type="text" 
                               class="form-control @error('fakultas_nama') is-invalid @enderror" 
                               id="fakultas_nama" 
                               name="fakultas_nama" 
                               value="{{ old('fakultas_nama') }}"
                               placeholder="Contoh: Fakultas Teknik"
                               required>
                        @error('fakultas_nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection