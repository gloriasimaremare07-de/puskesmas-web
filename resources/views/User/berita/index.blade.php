@extends('user.layouts.app')

@section('title', 'Berita Puskesmas')

@section('content')
{{-- Bagian Hero/Banner Atas --}}
<div class="py-5 mb-5 text-white" style="background: linear-gradient(rgba(25, 135, 84, 0.8), rgba(25, 135, 84, 0.8)), url('https://source.unsplash.com/1200x400?hospital'); background-size: cover; background-position: center;">
    <div class="container text-center py-4">
        <h1 class="fw-bold display-4">Pusat Berita & Informasi</h1>
        <p class="lead">Update terbaru mengenai layanan dan kesehatan masyarakat.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        {{-- Loop Data Berita --}}
        @forelse($beritas as $b)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; transition: transform 0.3s;">
                    <div class="card-body p-4">
                        <div class="badge bg-success mb-3">Informasi</div>
                        <h4 class="fw-bold mb-3">{{ $b->judul }}</h4>
                        <p class="text-muted small mb-4">
                            <i class="bi bi-calendar3 me-2"></i> {{ $b->created_at->format('d M Y') }}
                        </p>
                        <p class="card-text text-secondary mb-4">
                            {{ Str::limit(strip_tags($b->konten), 120) }}
                        </p>
                        <a href="{{ route('berita.show', $b->id) }}" class="btn btn-success mt-auto w-100 fw-bold py-2 shadow-sm" style="border-radius: 10px;">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @empty
            {{-- Tampilan Standar Jika Data Kosong Agar Tidak Jelek --}}
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 15px; border-top: 5px solid #198754 !important;">
                    <i class="bi bi-info-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold">Layanan 24 Jam</h5>
                    <p class="text-muted small">Puskesmas kami tetap melayani kebutuhan darurat Anda kapan saja.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 15px; border-top: 5px solid #198754 !important;">
                    <i class="bi bi-shield-check text-success mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold">Protokol Kesehatan</h5>
                    <p class="text-muted small">Kami selalu menerapkan standar kebersihan tinggi untuk keamanan pasien.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center" style="border-radius: 15px; border-top: 5px solid #198754 !important;">
                    <i class="bi bi-megaphone text-success mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold">Belum Ada Berita</h5>
                    <p class="text-muted small">Saat ini belum ada pengumuman terbaru. Cek kembali nanti.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-10px);
    }
</style>
@endsection