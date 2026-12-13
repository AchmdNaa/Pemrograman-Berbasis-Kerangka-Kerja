@extends('layouts.app')

@section('title', "Hello, {$nama}")

@section('content')
    <div class="card">
        <h1>Hello, {{ $nama }}!</h1>
        <p>Halaman ini dibuat dengan pola <strong>Route → Controller → View</strong>:</p>
        <table>
            <tr><td>Route</td><td><code>{{ request()->path() }}</code></td></tr>
            <tr><td>Controller</td><td><code>{{ 'HelloController@'.request()->route()->getActionMethod() }}</code></td></tr>
            <tr><td>View</td><td><code>resources/views/hello.blade.php</code></td></tr>
            <tr><td>Waktu server (WIB)</td><td>{{ $waktu->translatedFormat('l, d F Y H:i:s') }}</td></tr>
        </table>
    </div>
@endsection
