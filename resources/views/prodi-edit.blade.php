@extends('layouts.app')

@section('title', 'Edit Program Studi')

@section('content')
<div class="container">
    <div class="mt-4">
        <h1>Edit Program Studi</h1>
        <hr>
        
        <!-- Kembali ke halaman daftar -->
        <a href="{{ route('prodi') }}" class="btn btn-secondary mb-3">
            ← Kembali
        </a>
        
        <!-- Form Edit Prodi -->
        <div class="card">
            <div class="card-body">
                <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
                    @csrf
                    
                    <!-- Input Nama Prodi -->
                    <div class="mb-3">
                        <label for="prodi_nama" class="form-label">Nama Program Studi <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('prodi_nama') is-invalid @enderror" 
                               id="prodi_nama" 
                               name="prodi_nama" 
                               placeholder="Contoh: Teknik Informatika"
                               value="{{ old('prodi_nama', $prodi->prodi_nama) }}"
                               required>
                        @error('prodi_nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    
                    <!-- Dropdown Fakultas -->
                    <div class="mb-3">
                        <label for="fakultas_id" class="form-label">Fakultas</label>
                        <select class="form-select @error('fakultas_id') is-invalid @enderror" 
                                id="fakultas_id" 
                                name="fakultas_id">
                            <option value="">-- Pilih Fakultas (Opsional) --</option>
                            @foreach($fakultas as $f)
                            <option value="{{ $f->id }}" 
                                    {{ old('fakultas_id', $prodi->fakultas_id) == $f->id ? 'selected' : '' }}>
                                {{ $f->fakultas_nama }}
                            </option>
                            @endforeach
                        </select>
                        @error('fakultas_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    
                    <!-- Tombol Update -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square"></i> Update
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
        
    </div>
</div>
@endsection