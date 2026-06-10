@extends('layouts.app')

@section('title', 'Home - Kelas 6A')

@section('content')
<div class="container mt-4">
    
    <!-- Card dengan animasi zoom-in -->
    <div class="card" data-aos="zoom-in" data-aos-duration="1000">
        <div class="card-body">
            
            <!-- Judul dengan animasi fade-down -->
            <h1 class="card-title text-center mb-3" data-aos="fade-down" data-aos-delay="100">
                Selamat Datang!
            </h1>
            
            <!-- Paragraf dengan animasi fade-up -->
            <p class="card-text text-center" data-aos="fade-up" data-aos-delay="200">
                Ini adalah halaman Home di proyek Laravel Saya.
            </p>
            
            <!-- Tombol dengan animasi fade-up + bounce -->
            <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="300">
                <a href="/profil" class="btn btn-primary" data-aos="bounce" data-aos-delay="400">
                    Lihat Profil
                </a>
            </div>
            
        </div>
    </div>
    
</div>
@endsection