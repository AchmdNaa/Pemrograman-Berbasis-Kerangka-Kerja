# Tugas Pemrograman Berbasis Kerangka Kerja (PBKK) — Pertemuan 13

**Nama:** Achmad Najwa
**NIM:** 5025231265
**Kelas:** PBKK D
**Materi:** Instalasi Laravel dan Program **Hello World**

---

## Daftar Isi

1. [Landasan Teori Singkat](#1-landasan-teori-singkat)
2. [Instalasi Laravel](#2-instalasi-laravel)
3. [Struktur Folder Penting](#3-struktur-folder-penting)
4. [Implementasi Hello World](#4-implementasi-hello-world)
5. [Menjalankan Aplikasi](#5-menjalankan-aplikasi)
6. [Hasil](#6-hasil)
7. [Kesimpulan](#7-kesimpulan)

---

## 1. Landasan Teori Singkat

**Laravel** adalah framework PHP berbasis pola **MVC (Model–View–Controller)**. Permintaan dari browser masuk ke **route**, diteruskan ke **controller**, lalu controller mengirim data ke **view** (template **Blade**) yang dikembalikan sebagai HTML.

| Komponen | Peran | Lokasi |
|---|---|---|
| Route | Memetakan URL ke aksi | `routes/web.php` |
| Controller | Mengolah permintaan, menyiapkan data | `app/Http/Controllers` |
| View (Blade) | Menampilkan data sebagai HTML | `resources/views` |
| Artisan | CLI bawaan Laravel (serve, make:controller, route:list, dst.) | `php artisan` |

## 2. Instalasi Laravel

Prasyarat: **PHP ≥ 8.3** dan **Composer**.

```bash
php -v
composer -V

# Membuat proyek baru
composer create-project laravel/laravel hello-laravel
cd hello-laravel

# (atau memakai installer Laravel)
# composer global require laravel/installer
# laravel new hello-laravel
```

Hasil pengecekan versi:

```text
$ php artisan --version
Laravel Framework 13.35.0
```

Karena latihan ini tidak memakai database, sesi dan cache disimpan di file (`SESSION_DRIVER=file`, `CACHE_STORE=file` pada `.env`).

## 3. Struktur Folder Penting

```text
hello-laravel/
├── app/Http/Controllers/HelloController.php   # controller Hello World
├── resources/views/
│   ├── layouts/app.blade.php                  # layout induk (header, footer)
│   ├── welcome.blade.php                      # halaman beranda
│   └── hello.blade.php                        # halaman Hello World
├── routes/
│   ├── web.php                                # route aplikasi
│   └── console.php                            # perintah Artisan "hello"
└── .env.example
```

## 4. Implementasi Hello World

Hello World dibuat dengan empat cara, dari yang paling sederhana sampai pola MVC lengkap.

### 4.1 Route

```php
// routes/web.php
use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

// 1. Route yang langsung mengembalikan teks (tanpa view)
Route::get('/hello-text', fn () => 'Hello World dari Laravel!');

// 2. Route yang langsung menampilkan view
Route::view('/', 'welcome', ['versi' => app()->version()])->name('home');

// 3. Route ke controller -> view (pola MVC)
Route::get('/hello', [HelloController::class, 'index'])->name('hello');

// 4. Route dengan parameter
Route::get('/hello/{nama}', [HelloController::class, 'sapa'])
    ->where('nama', '[A-Za-z\-]+')
    ->name('hello.sapa');
```

`->where()` membatasi parameter hanya huruf dan tanda hubung, sehingga URL seperti `/hello/<script>` tidak cocok dan menghasilkan 404.

### 4.2 Controller

Dibuat dengan `php artisan make:controller HelloController`.

```php
// app/Http/Controllers/HelloController.php
class HelloController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'nama'  => 'Dunia',
            'waktu' => now()->timezone('Asia/Jakarta')->locale('id'),
        ]);
    }

    public function sapa(string $nama): View
    {
        return view('hello', [
            'nama'  => ucwords(str_replace('-', ' ', $nama)),
            'waktu' => now()->timezone('Asia/Jakarta')->locale('id'),
        ]);
    }
}
```

### 4.3 View (Blade)

```blade
{{-- resources/views/hello.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Hello, {{ $nama }}!</h1>
        ...
    </div>
@endsection
```

`{{ $nama }}` otomatis di-*escape* oleh Blade, sehingga input dari URL aman dari XSS.

### 4.4 Perintah Artisan

```php
// routes/console.php
Artisan::command('hello {nama=Dunia}', function (string $nama) {
    $this->info("Hello, {$nama}! (dari Artisan)");
});
```

## 5. Menjalankan Aplikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve          # buka http://127.0.0.1:8000
```

Daftar route:

```text
$ php artisan route:list
  GET|HEAD  / ........................................................... home
  GET|HEAD  hello .............................. hello › HelloController@index
  GET|HEAD  hello-text ...................................... routes/web.php:7
  GET|HEAD  hello/{nama} ................... hello.sapa › HelloController@sapa
  GET|HEAD  up vendor/laravel/framework/src/Illuminate/Foundation/Configurati…
```

Perintah Artisan:

```text
$ php artisan hello Najwa
Hello, Najwa! (dari Artisan)
```

## 6. Hasil

**Beranda (`/`)** — menampilkan versi Laravel dan PHP:

![Beranda](images/01-beranda.png)

**Hello World lewat controller (`/hello`)**:

![Hello](images/02-hello.png)

**Hello dengan parameter route (`/hello/Najwa`)**:

![Hello parameter](images/03-hello-parameter.png)

**Hello World tanpa view (`/hello-text`)**:

![Hello text](images/04-hello-text.png)

## 7. Kesimpulan

- Laravel dipasang dengan `composer create-project`, lalu dijalankan dengan `php artisan serve`.
- Hello World paling sederhana cukup satu baris route; untuk aplikasi nyata dipakai pola **Route → Controller → View**.
- Parameter route dan Blade memudahkan membuat halaman dinamis, dengan validasi pola URL (`where`) dan *escaping* otomatis untuk keamanan.
