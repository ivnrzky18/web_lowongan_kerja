<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountingPeriodController;
use App\Http\Controllers\CashBankController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalGuruController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\UnitController;
use App\Models\Suplier;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\QuizSoalController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AktivitasInteraktifController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumReplyController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\KarierController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\JadwalMentorController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PelatihanRegistrationController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;


Route::get('/', function () {
    return view('frontend');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('accounts', AccountController::class);
    Route::resource('journals', JournalEntryController::class);
    Route::post('transaksi/reset', [JournalEntryController::class,'reset_transaksi'])->name('transaksi.reset');
    
    Route::get('laporan/jurnal-umum', [ReportController::class, 'jurnalUmum'])->name('laporan.jurnal-umum');
    Route::get('laporan/neraca-saldo', [ReportController::class, 'trialBalance'])->name('laporan.neraca-saldo');
    Route::get('laporan/laba-rugi', [ReportController::class, 'incomeStatement'])->name('laporan.laba-rugi');
    Route::get('neraca-saldo', [ReportController::class, 'trialBalance'])->name('laporan.neraca-saldo');
    Route::get('laba-rugi', [ReportController::class, 'incomeStatement'])->name('laporan.laba-rugi');
    Route::get('neraca', [ReportController::class, 'balanceSheet'])->name('laporan.neraca');
    Route::get('perubahan-modal', [ReportController::class, 'equityChange'])->name('laporan.perubahan-modal');
    Route::get('arus-kas', [ReportController::class, 'cashFlow'])->name('laporan.arus-kas');

    Route::get('/journals/penyesuaian/index', [JournalEntryController::class, 'indexPenyesuaian'])->name('journals.penyesuaian');
    Route::post('/journals/penyesuaian/store', [JournalEntryController::class, 'storePenyesuaian'])->name('journals.penyesuaian.store');

    Route::get('/journals/penutup/index', [JournalEntryController::class, 'indexPenutup'])->name('journals.penutup');
    Route::post('/journals/penutup/store', [JournalEntryController::class, 'storePenutup'])->name('journals.penutup.store');

    Route::get('/buku-besar', [LedgerController::class, 'index'])->name('ledger.index');

    Route::get('/kas-bank', [CashBankController::class, 'index'])->name('cashbank.index');
    Route::post('/kas-bank', [CashBankController::class, 'store'])->name('cashbank.store');

    Route::resource('/periode-akuntansi', AccountingPeriodController::class)->except(['show']);
    Route::resource('units', UnitController::class);
    
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('jadwal-guru', JadwalGuruController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('/Daftar-suplier', SuplierController::class);
    Route::resource('santri', SantriController::class);
    Route::resource('quiz_soal', QuizSoalController::class);
    Route::resource('aktivitas', AktivitasController::class);
    Route::resource('aktivitas_interaktif', AktivitasInteraktifController::class);
    Route::resource('forum', ForumController::class);

    // CareerEase
    Route::get('/pendidikan', [PendidikanController::class, 'index'])->name('pendidikan.index');
    Route::get('/karier', [KarierController::class, 'index'])->name('karier.index');
    Route::resource('mentor', MentorController::class);
     Route::get('cetak-mentor', [MentorController::class, 'cetakMentor'])->name('cetak-mentor');
    Route::resource('jadwalmentor', JadwalMentorController::class);
         Route::get('cetak-jadwalmentor', [JadwalMentorController::class, 'cetakJadwalMentor'])->name('cetak-jadwal');
    Route::resource('artikel', ArtikelController::class);
    Route::resource('lowongan', \App\Http\Controllers\LowonganController::class);
    Route::get('cetak-lowongan', [LowonganController::class, 'cetakLowongan'])->name('cetak-lowongan');
   Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
    Route::get('cetak-lamaran', [LamaranController::class, 'cetakLamaran'])->name('cetak-lamaran');
Route::get('/lamaran/create', [LamaranController::class, 'create'])->name('lamaran.create');
Route::post('/lamaran/store', [LamaranController::class, 'store'])->name('lamaran.store');
Route::get('/lamaran/{id}/edit', [LamaranController::class, 'edit'])->name('lamaran.edit');
Route::post('/lamaran/{id}/update', [LamaranController::class, 'update'])->name('lamaran.update');
Route::get('/lamaran/{id}/delete', [LamaranController::class, 'destroy'])->name('lamaran.delete');
Route::resource('pelatihan', PelatihanController::class);

    // 🔹 PROFIL
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/create', [ProfilController::class, 'create'])->name('profil.create');
    Route::post('/profil', [ProfilController::class, 'store'])->name('profil.store');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
});
