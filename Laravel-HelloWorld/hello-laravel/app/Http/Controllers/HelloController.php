<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    /**
     * Halaman Hello World: data dikirim dari controller ke view.
     */
    public function index(): View
    {
        return view('hello', [
            'nama'  => 'Dunia',
            'waktu' => now()->timezone('Asia/Jakarta')->locale('id'),
        ]);
    }

    /**
     * Hello dengan parameter route, contoh: /hello/Najwa
     */
    public function sapa(string $nama): View
    {
        return view('hello', [
            'nama'  => ucwords(str_replace('-', ' ', $nama)),
            'waktu' => now()->timezone('Asia/Jakarta')->locale('id'),
        ]);
    }
}
