@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="max-w-lg mx-auto bg-white shadow-lg rounded-lg p-6">

    <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">
        Edit Mahasiswa
    </h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2 font-medium">Nama</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $mahasiswa->nama) }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">NIM</label>
            <input
                type="text"
                name="nim"
                value="{{ old('nim', $mahasiswa->nim) }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-medium">Jurusan</label>

            <select name="jurusan_id" class="w-full border rounded-lg p-2">
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}"
                        {{ $mahasiswa->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                        {{ $jurusan->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3">
            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Update
            </button>

            <a href="{{ route('mahasiswa.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection