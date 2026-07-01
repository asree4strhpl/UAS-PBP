@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="bg-white rounded-lg shadow p-6 mb-6">

    <h1 class="text-3xl font-bold text-blue-600">
        Selamat Datang, {{ Auth::user()->name }} 👋
    </h1>

    <p class="text-gray-500 mt-2">
        Sistem Informasi Data Mahasiswa
    </p>

</div>

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-blue-600 text-white rounded-lg p-6 shadow">

        <h2 class="text-xl font-semibold">
            👨 Total Mahasiswa
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalMahasiswa }}
        </p>

    </div>

    <div class="bg-green-600 text-white rounded-lg p-6 shadow">

        <h2 class="text-xl font-semibold">
            🏫 Total Jurusan
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalJurusan }}
        </p>

    </div>

</div>

<div class="mt-8 flex gap-4">

    <a href="{{ route('mahasiswa.index') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

        Kelola Mahasiswa

    </a>

    <a href="{{ route('jurusan.index') }}"
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

        Kelola Jurusan

    </a>

</div>

@endsection