@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 style="color:#38bdf8; font-weight:700; margin-bottom:10px;">Karier & Pekerjaan</h1>
    <p style="max-width:700px; margin:0 auto 50px; color:#cbd5e1;">
        Temukan panduan dan tips untuk membangun karier impianmu. 
        CareerEase membantu kamu menyiapkan langkah awal, meningkatkan keterampilan, 
        dan meraih pekerjaan yang sesuai dengan passion serta potensi diri.
    </p>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card bg-dark text-light border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-info fw-bold">Persiapan Karier</h5>
                    <p class="card-text">Pelajari cara membuat CV dan portofolio yang menarik untuk menarik perhatian perekrut profesional.</p>
                    <a href="#" class="btn btn-outline-info mt-2">Pelajari</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-light border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-info fw-bold">Tips Wawancara</h5>
                    <p class="card-text">Dapatkan panduan menghadapi wawancara kerja dengan percaya diri dan tampil maksimal di depan HRD.</p>
                    <a href="#" class="btn btn-outline-info mt-2">Lihat Tips</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-light border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-info fw-bold">Pengembangan Karier</h5>
                    <p class="card-text">Kembangkan kemampuan profesionalmu dan raih jenjang karier yang lebih tinggi di dunia kerja.</p>
                    <a href="#" class="btn btn-outline-info mt-2">Mulai Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
