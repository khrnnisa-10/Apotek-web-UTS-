<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// === Import semua Controller yang kamu punya ===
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
use App\Http\Controllers\SantriController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\QuizSoalController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AktivitasInteraktifController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumReplyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\KonsultasiController;


Route::get('/konsultasi', [KonsultasiController::class, 'index']);



// =======================
// 🌿 FRONTEND (tanpa login)
// =======================
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');

// =======================
// 🔐 DASHBOARD (wajib login)
// =======================
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // === Modul-modul akuntansi ===
    Route::resource('accounts', AccountController::class);
    Route::resource('journals', JournalEntryController::class);
    Route::post('transaksi/reset', [JournalEntryController::class, 'reset_transaksi'])->name('transaksi.reset');

    // === Laporan ===
    Route::get('laporan/jurnal-umum', [ReportController::class, 'jurnalUmum'])->name('laporan.jurnal-umum');
    Route::get('laporan/neraca-saldo', [ReportController::class, 'trialBalance'])->name('laporan.neraca-saldo');
    Route::get('laporan/laba-rugi', [ReportController::class, 'incomeStatement'])->name('laporan.laba-rugi');
    Route::get('neraca-saldo', [ReportController::class, 'trialBalance'])->name('laporan.neraca-saldo');
    Route::get('laba-rugi', [ReportController::class, 'incomeStatement'])->name('laporan.laba-rugi');
    Route::get('neraca', [ReportController::class, 'balanceSheet'])->name('laporan.neraca');
    Route::get('perubahan-modal', [ReportController::class, 'equityChange'])->name('laporan.perubahan-modal');
    Route::get('arus-kas', [ReportController::class, 'cashFlow'])->name('laporan.arus-kas');

    // === Jurnal ===
    Route::get('/journals/penyesuaian/index', [JournalEntryController::class, 'indexPenyesuaian'])->name('journals.penyesuaian');
    Route::post('/journals/penyesuaian/store', [JournalEntryController::class, 'storePenyesuaian'])->name('journals.penyesuaian.store');
    Route::get('/journals/penutup/index', [JournalEntryController::class, 'indexPenutup'])->name('journals.penutup');
    Route::post('/journals/penutup/store', [JournalEntryController::class, 'storePenutup'])->name('journals.penutup.store');

    // === Buku Besar & Kas ===
    Route::get('/buku-besar', [LedgerController::class, 'index'])->name('ledger.index');
    Route::get('/kas-bank', [CashBankController::class, 'index'])->name('cashbank.index');
    Route::post('/kas-bank', [CashBankController::class, 'store'])->name('cashbank.store');

    // === Periode, Unit, Produk, dan lainnya ===
    Route::resource('/periode-akuntansi', AccountingPeriodController::class)->except(['show']);
    Route::resource('units', UnitController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('/Daftar-suplier', SuplierController::class);

    // === Akademik ===
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('jadwal-guru', JadwalGuruController::class);

    // === Pondok & Mentoring ===
    Route::resource('santri', SantriController::class);
    Route::resource('mentor', MentorController::class);

    // === Quiz dan Aktivitas ===
    Route::resource('quiz_soal', QuizSoalController::class);
    Route::resource('aktivitas', AktivitasController::class);
    Route::resource('aktivitas_interaktif', AktivitasInteraktifController::class);

    // === Forum ===
    Route::resource('forum', ForumController::class);
});


// =======================
// 🚪 LOGOUT (bebas akses)
// =======================
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    // Kembali ke halaman frontend (beranda)
    return redirect()->route('beranda');
})->name('logout');

