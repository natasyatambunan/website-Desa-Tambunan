<?php

// Models
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Wisata;
use App\Models\Ulasan;
use App\Models\UMKM;
use App\Models\Forum;
use App\Models\KomentarForum;
use App\Models\Gallery;
use App\Models\Informasi;

// Controllers
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\KomentarForumController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\HomepageController;

// Middleware
use App\Http\Middleware\AdminMiddleware;

use Illuminate\Support\Facades\Route;

Route::view('/', 'posts.index')->name('home');

// Berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('showberita');
//Berita

// Fasilitas
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas');
Route::get('/fasilitas/{fasilitas}', [FasilitasController::class, 'show'])->name('showfasilitas');
// Fasilitas

// UMKM
Route::get('/umkm', [UMKMController::class, 'index'])->name('umkm');
Route::get('/umkm/{umkm}', [UMKMController::class, 'show'])->name('showumkm');
// UMKM

// Wisata dan Budaya
Route::get('/wisata-budaya', [WisataController::class, 'index'])->name('wisata');
Route::get('/wisata-budaya/{wisata}', [WisataController::class, 'show'])->name('showwisata');
// Wisata dan Budaya

// Forum
Route::get('/forum', [ForumController::class, 'index'])->name('forum');
Route::get('/forum/{forum}', [ForumController::class, 'show'])->name('showforum');
// Forum

// Komentar Forum
Route::post('/forum/{forum}/komentar-forum', [KomentarForumController::class, 'store'])->name('komentarforum.store');
Route::put('/forum/{forum}/komentar-forum/{komentarForum}', [KomentarForumController::class, 'update'])->name('komentarforum.update');
Route::delete('/komentar-forum/{komentarForum}', [KomentarForumController::class, 'destroy'])->name('komentarforum.destroy');
// Komentar Forum

// Galeri
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::get('/galeri/{galeri}', [GalleryController::class, 'show'])->name('showgaleri');
Route::get('/create-galeri', [GalleryController::class, 'create'])->name('posts.creategaleri');
Route::post('/create-galeri', [GalleryController::class, 'store'])->name('posts.storegaleri');
Route::get('/galeri/{galeri}/edit', [GalleryController::class, 'edit'])->name('galeri.edit');
Route::put('/galeri/{galeri}', [GalleryController::class, 'update'])->name('galeri.update');
Route::delete('/galeri/{galeri}', [GalleryController::class, 'destroy'])->name('galeri.delete');
// Galeri

// Ulasan
Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
Route::put('/ulasan/{ulasan}', [UlasanController::class, 'update'])->name('ulasan.update');
Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');
// Ulasan

// Informasi Desa
Route::get('/', [InformasiController::class, 'index'])->name('home');
Route::post('/informasi', [InformasiController::class, 'store'])->name('informasi.store');
Route::put('/informasi/{informasi}', [InformasiController::class, 'update'])->name('informasi.update');
Route::delete('/informasi/{informasi}', [InformasiController::class, 'destroy'])->name('informasi.destroy');
Route::get('/informasi/{informasi}/edit', [InformasiController::class, 'edit'])->name('informasi.edit');
//Informasi Desa

Route::middleware('auth')->group(function() {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::put('/ulasan/{ulasan}', [UlasanController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::put('/ulasan/{ulasan}', [UlasanController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {

    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);

});

Route::get('/', [InformasiController::class, 'dashboard'])->name('home');


Route::middleware(['auth', AdminMiddleware::class])->group(function () {

    Route::get('/admin/dashboard', [ProfileController::class, 'index'])->name('profile');
    
    Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.delete');
    Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::post('/create-berita', [BeritaController::class, 'store'])->name('posts.storeberita');
    Route::put('/berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
    Route::get('/create-berita', [BeritaController::class, 'create'])->name('posts.createberita');

    Route::get('/create-fasilitas', [FasilitasController::class, 'create'])->name('posts.createfasilitas');
    Route::post('/create-fasilitas', [FasilitasController::class, 'store'])->name('posts.storefasilitas');
    Route::get('/fasilitas/{fasilitas}/edit', [FasilitasController::class, 'edit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{fasilitas}', [FasilitasController::class, 'update'])->name('fasilitas.update');
    Route::delete('/fasilitas/{fasilitas}', [FasilitasController::class, 'destroy'])->name('fasilitas.delete');

    Route::get('/create-umkm', [UMKMController::class, 'create'])->name('posts.createumkm');
    Route::post('/create-umkm', [UMKMController::class, 'store'])->name('posts.storeumkm');
    Route::get('/umkm/{umkm}/edit', [UMKMController::class, 'edit'])->name('umkm.edit');
    Route::put('/umkm/{umkm}', [UMKMController::class, 'update'])->name('umkm.update');
    Route::delete('/umkm/{umkm}', [UMKMController::class, 'destroy'])->name('umkm.delete');

    Route::get('/create-wisata-budaya', [WisataController::class, 'create'])->name('posts.createwisata');
    Route::post('/create-wisata-budaya', [WisataController::class, 'store'])->name('posts.storewisata');
    Route::get('/wisata-budaya/{wisata}/edit', [WisataController::class, 'edit'])->name('wisata.edit');
    Route::put('/wisata-budaya/{wisata}', [WisataController::class, 'update'])->name('wisata.update');
    Route::delete('/wisata-budaya/{wisata}', [WisataController::class, 'destroy'])->name('wisata.delete');

    Route::get('/create-forum', [ForumController::class, 'create'])->name('posts.createforum');
    Route::post('/create-forum', [ForumController::class, 'store'])->name('posts.storeforum');
    Route::get('/forum/{forum}/edit', [ForumController::class, 'edit'])->name('forum.edit');
    Route::put('/forum/{forum}', [ForumController::class, 'update'])->name('forum.update');
    Route::delete('/forum/{forum}', [ForumController::class, 'destroy'])->name('forum.delete');

    Route::get('/create-galeri', [GalleryController::class, 'create'])->name('posts.creategaleri');
    Route::post('/create-galeri', [GalleryController::class, 'store'])->name('posts.storegaleri');
    Route::get('/galeri/{galeri}/edit', [GalleryController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{galeri}', [GalleryController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{galeri}', [GalleryController::class, 'destroy'])->name('galeri.delete');

    Route::post('/informasi', [InformasiController::class, 'store'])->name('informasi.store');
    Route::put('/informasi/{informasi}', [InformasiController::class, 'update'])->name('informasi.update');
    Route::delete('/informasi/{informasi}', [InformasiController::class, 'destroy'])->name('informasi.destroy');
    Route::get('/informasi/{informasi}/edit', [InformasiController::class, 'edit'])->name('informasi.edit');

    Route::get('/admin/berita', [BeritaController::class, 'beritaIndex'])->name('admin.adminberita');
    Route::get('/admin/fasilitas', [FasilitasController::class, 'fasilitasIndex'])->name('admin.adminfasilitas');
    Route::get('admin/umkm', [UMKMController::class, 'UMKMIndex'])->name('admin.adminumkm');
    Route::get('admin/wisata-budaya', [WisataController::class, 'wisataIndex'])->name('admin.adminwisata');
    Route::get('admin/forum', [ForumController::class, 'forumIndex'])->name('admin.adminforum');
    Route::get('admin/galeri', [GalleryController::class, 'galeriIndex'])->name('admin.admingaleri');
    Route::get('admin/informasi', [InformasiController::class, 'informasiIndex'])->name('admin.admininformasi');







});