@extends('layouts.app')

@section('content')
<div class="container py-5 text-center text-light">
    <h1 class="fw-bold mb-3" style="color:#38bdf8;">Pendidikan</h1>
    <p class="mb-5" style="max-width:700px; margin:auto; color:#cbd5e1;">
        Dapatkan panduan, tips, dan bimbingan untuk menentukan arah pendidikan yang tepat. 
        CareerEase membantu kamu memahami potensi diri, memilih jurusan yang sesuai, dan menyiapkan langkah menuju masa depan yang gemilang.
    </p>

    <div class="row justify-content-center g-4">

        <!-- Kartu 1 -->
        <div class="col-md-4">
            <div class="card bg-dark border-0 shadow-lg h-100 hover-card">
                <div class="card-body p-4">
                    <h5 class="card-title" style="color:#38bdf8;">Panduan Jurusan Kuliah</h5>
                    <p class="card-text" style="color:#cbd5e1;">
                        Pelajari jurusan kuliah yang cocok dengan minat, kemampuan, dan peluang karier masa depan.
                    </p>
                    <a href="#" class="btn btn-outline-info mt-3">Pelajari</a>
                </div>
            </div>
        </div>

        <!-- Kartu 2 -->
        <div class="col-md-4">
            <div class="card bg-dark border-0 shadow-lg h-100 hover-card">
                <div class="card-body p-4">
                    <h5 class="card-title" style="color:#38bdf8;">Bimbingan Belajar Efektif</h5>
                    <p class="card-text" style="color:#cbd5e1;">
                        Dapatkan strategi belajar terbaik agar prestasi akademikmu meningkat dengan cara yang menyenangkan.
                    </p>
                    <a href="#" class="btn btn-outline-info mt-3">Lihat Tips</a>
                </div>
            </div>
        </div>

        <!-- Kartu 3 -->
        <div class="col-md-4">
            <div class="card bg-dark border-0 shadow-lg h-100 hover-card">
                <div class="card-body p-4">
                    <h5 class="card-title" style="color:#38bdf8;">Konsultasi Beasiswa</h5>
                    <p class="card-text" style="color:#cbd5e1;">
                        Ingin kuliah tapi bingung biaya? Temukan info dan panduan lengkap seputar beasiswa di dalam dan luar negeri.
                    </p>
                    <a href="#" class="btn btn-outline-info mt-3">Cari Beasiswa</a>
                </div>
            </div>
        </div>
    </div>



<style>
    .hover-card {
        transition: all 0.3s ease;
        border-radius: 15px;
    }
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 0 25px rgba(56, 189, 248, 0.4);
    }
    .btn-outline-info:hover {
        background-color: #38bdf8;
        color: #0f172a;
    }
</style>
@endsection
