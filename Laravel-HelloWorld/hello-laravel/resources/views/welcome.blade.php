@extends('layouts.app')

@section('title', 'Beranda · Hello Laravel')

@section('content')
    <div class="card">
        <h1>Laravel berhasil terpasang 🎉</h1>
        <p>Aplikasi ini adalah latihan Pertemuan 13: instalasi Laravel dan program Hello World.</p>
        <table>
            <tr><td>Versi Laravel</td><td><code>{{ $versi }}</code></td></tr>
            <tr><td>Versi PHP</td><td><code>{{ PHP_VERSION }}</code></td></tr>
            <tr><td>Environment</td><td><code>{{ app()->environment() }}</code></td></tr>
        </table>
        <p style="margin-top:24px">Coba buka <a href="{{ route('hello') }}">/hello</a> atau
            <a href="{{ route('hello.sapa', 'Najwa') }}">/hello/Najwa</a>.</p>
    </div>
@endsection
