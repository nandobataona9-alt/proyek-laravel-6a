@extends('layouts.app')

@section('title', 'Profil - Kelas 6A')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <!-- Card Utama dengan animasi zoom-in -->
            <div class="card shadow-lg border-0" data-aos="zoom-in" data-aos-duration="1000">
                <div class="card-body text-center p-5">
                    
                    <!-- Avatar Inisial dengan animasi flip-up -->
                    <div class="mb-4" data-aos="flip-up" data-aos-delay="100">
                        <div class="avatar-initials mx-auto">
                            FF
                        </div>
                    </div>
                    
                    <!-- Nama dengan animasi fade-up -->
                    <h2 class="mb-2" data-aos="fade-up" data-aos-delay="200">
                        Fransiskus Fernando.S Bataona
                    </h2>
                    
                    <!-- Subtitle dengan animasi fade-up -->
                    <p class="text-muted mb-4" data-aos="fade-up" data-aos-delay="300">
                        Mahasiswa - Kelas 6A
                    </p>
                    
                    <!-- Info Cards dengan animasi staggered -->
                    <div class="row g-3 mb-4">
                        <div class="col-6" data-aos="fade-right" data-aos-delay="400">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">NIM</small>
                                <strong class="text-primary fs-5">23123026</strong>
                            </div>
                        </div>
                        <div class="col-6" data-aos="fade-left" data-aos-delay="500">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Kelas</small>
                                <strong class="text-success fs-5">6A</strong>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Badge dengan animasi fade-up -->
                    <span class="badge bg-primary fs-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                        Pemrograman Web 2
                    </span>
                    
                    <hr data-aos="fade" data-aos-delay="700">
                    
                    <!-- Buttons dengan animasi bounce -->
                    <div class="mt-4" data-aos="fade-up" data-aos-delay="800">
                        <a href="/" class="btn btn-outline-secondary me-2" data-aos="fade-right" data-aos-delay="900">
                            ← Home
                        </a>
                        <button class="btn btn-primary" 
                                onclick="alert('Terima kasih telah mengunjungi profil saya!')"
                                data-aos="fade-left" data-aos-delay="1000" data-aos-anchor-placement="top-center">
                            👋 Contact
                        </button>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS untuk Avatar Inisial -->
<style>
    .avatar-initials {
        width: 150px;
        height: 150px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 48px;
        font-weight: bold;
        text-transform: uppercase;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        margin: 0 auto;
        transition: transform 0.3s ease;
    }
    
    .avatar-initials:hover {
        transform: scale(1.05);
    }
</style>

@endsection