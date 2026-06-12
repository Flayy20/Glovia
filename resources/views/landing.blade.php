@extends('layouts.app')

@section('title', 'Glovia - Menjembatani Dunia Melalui Bahasa Isyarat')

@section('content')
<!-- Hero Section -->
<section class="max-w-7xl mx-auto px-margin-page py-16 md:py-24 grid md:grid-cols-2 gap-gap-grid items-center mt-8 animate-fade-up reveal">
    <div class="flex flex-col gap-6">
        <h1 class="font-headline-lg text-4xl md:text-5xl lg:text-6xl text-text-primary leading-tight tracking-tight">
            Menjembatani Dunia Melalui Bahasa Isyarat
        </h1>
        <p class="font-body-md text-lg text-text-secondary max-w-lg">
            Platform aksesibilitas real-time tercanggih yang ditenagai oleh AI untuk memfasilitasi komunikasi tanpa batas bagi komunitas Tuli dan Teman Dengar. Terjemahkan isyarat ke teks dan suara seketika.
        </p>
        <div class="flex flex-wrap gap-4 mt-4">
            <a class="bg-primary text-on-primary px-8 py-3 rounded-lg ..." href="{{ route('dashboard') }}">
                Mulai Sekarang
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </div>
    <div class="relative group">
        <div class="aspect-video bg-surface-container rounded-[24px] border border-border overflow-hidden shadow-xl transition-all duration-500 group-hover:shadow-2xl">
            <img alt="Real-time Translation Visual" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFZdIgkU-REozQaJLEioKBQpiSblSr4zrN8DTNVwNhgUS4Lgki2EzDyhJrnmRh8X7bPNuWwB8syQFh83cPINYa2OlBe-G7yrdq9b8qCnlh62jMIJrZiSCfh2x1Qt5aSdeMv1weuta5DgImtW2XRQpI53tKaFilyAwiKRJT3-YUIMiSWAdjhJDqOLOEVht_0hqh7QUiLNW1uSvqNM20fHEuoXOlJdyYmSSwO3wPa0btvcuqn7sOw6AaVD3dkfiwKDUTOcj_amFOehA">
            <div class="absolute bottom-6 left-6 right-6 p-4 bg-surface/90 backdrop-blur-md rounded-xl border border-white/20 shadow-sm flex items-center gap-4">
                <div class="w-3 h-3 bg-success rounded-full animate-pulse"></div>
                <span class="font-headline-sm text-primary">"Apa kabar?"</span>
                <span class="ml-auto text-label-sm text-text-secondary">Penerjemahan Aktif</span>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Unggulan dengan id="fitur" -->
<section id="fitur" class="max-w-7xl mx-auto px-margin-page py-16 bg-surface-container-low rounded-[40px] my-16 md:py-24 reveal">
    <div class="text-center mb-12">
        <h2 class="font-headline-lg text-3xl text-text-primary">Fitur Unggulan</h2>
        <p class="font-body-md text-text-secondary mt-2">Teknologi yang dirancang untuk inklusivitas total.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gap-grid">
        <div class="bg-surface p-padding-card rounded-[24px] border border-border interactive-card flex flex-col justify-between">
            <div>
                <div class="w-14 h-14 bg-primary-fixed rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-primary text-3xl">videocam</span>
                </div>
                <h3 class="font-headline-sm text-xl text-text-primary mb-3">Penerjemah Real-time</h3>
                <p class="font-body-md text-text-secondary">Teknologi computer vision kami menangkap setiap gerakan isyarat dengan presisi tinggi.</p>
            </div>
            <!-- Badge "Akurasi 99%" telah dihapus -->
        </div>
        <div class="bg-surface p-padding-card rounded-[24px] border border-border interactive-card">
            <div class="w-14 h-14 bg-tertiary-fixed rounded-2xl flex items-center justify-center mb-6 shadow-sm">
                <span class="material-symbols-outlined text-tertiary text-3xl">menu_book</span>
            </div>
            <h3 class="font-headline-sm text-xl text-text-primary mb-3">Kamus Gesture</h3>
            <p class="font-body-md text-text-secondary">Akses ribuan kosakata bahasa isyarat dari berbagai dialek dengan panduan visual berkualitas HD.</p>
        </div>
        <div class="bg-surface p-padding-card rounded-[24px] border border-border interactive-card">
            <div class="w-14 h-14 bg-secondary-fixed rounded-2xl flex items-center justify-center mb-6 shadow-sm">
                <span class="material-symbols-outlined text-secondary text-3xl">accessibility_new</span>
            </div>
            <h3 class="font-headline-sm text-xl text-text-primary mb-3">Aksesibilitas</h3>
            <p class="font-body-md text-text-secondary">Tersedia di berbagai perangkat untuk memastikan Anda tetap terhubung di mana saja tanpa hambatan.</p>
        </div>
    </div>
</section>

<!-- Cara Kerja dengan id="cara-kerja" -->
<section id="cara-kerja" class="max-w-7xl mx-auto px-margin-page py-16 md:py-24 reveal">
    <div class="text-center mb-16">
        <h2 class="font-headline-lg text-3xl text-text-primary">Hanya 3 Langkah Mudah</h2>
        <p class="font-body-md text-text-secondary mt-2">Mulai berkomunikasi dalam hitungan detik.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
        <div class="hidden md:block absolute top-12 left-1/4 right-1/4 h-0.5 border-t-2 border-dashed border-border z-0"></div>
        <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-primary text-on-primary rounded-full flex items-center justify-center mb-6 shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:shadow-primary/30">
                <span class="material-symbols-outlined text-4xl">photo_camera</span>
            </div>
            <h4 class="font-headline-sm text-text-primary mb-2 text-xl">1. Aktifkan Kamera</h4>
            <p class="font-body-md text-text-secondary px-4">Beri izin akses kamera pada perangkat Anda dengan satu klik mudah melalui peramban.</p>
        </div>
        <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-primary text-on-primary rounded-full flex items-center justify-center mb-6 shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:shadow-primary/30">
                <span class="material-symbols-outlined text-4xl">back_hand</span>
            </div>
            <h4 class="font-headline-sm text-text-primary mb-2 text-xl">2. Berikan Isyarat</h4>
            <p class="font-body-md text-text-secondary px-4">Lakukan gerakan bahasa isyarat di depan kamera. AI akan mendeteksi setiap titik gerak.</p>
        </div>
        <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-primary text-on-primary rounded-full flex items-center justify-center mb-6 shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:shadow-primary/30">
                <span class="material-symbols-outlined text-4xl">translate</span>
            </div>
            <h4 class="font-headline-sm text-text-primary mb-2 text-xl">3. Dapatkan Hasil</h4>
            <p class="font-body-md text-text-secondary px-4">Teks dan suara terjemahan muncul seketika, memungkinkan percakapan dua arah yang lancar.</p>
        </div>
    </div>
</section>
@endsection