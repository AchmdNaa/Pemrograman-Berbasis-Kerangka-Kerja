<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('hello {nama=Dunia}', function (string $nama) {
    $this->info("Hello, {$nama}! (dari Artisan)");
})->purpose('Contoh perintah Artisan Hello World');
