@extends('layouts.master')

@section('title', 'PHP di Blade')

@section('content')
    <div class="container py-4">
        <h1>Halo, {{ $nama }}!</h1>

        @if ($umur >= 18)
            <p>Umur {{ $umur }} tahun: sudah dewasa.</p>
        @else
            <p>Umur {{ $umur }} tahun: belum dewasa.</p>
        @endif

        <h2>Daftar Buah</h2>
        <ul>
            @foreach ($buah as $b)
                <li>{{ $b }}</li>
            @endforeach
        </ul>
    </div>
@endsection