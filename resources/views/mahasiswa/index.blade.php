@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="bg-white shadow-lg rounded-lg p-6">

    <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
        Daftar Mahasiswa
    </h1>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-5">

        <form action="{{ route('mahasiswa.index') }}" method="GET" class="flex gap-2">

            <input
                type="text"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="Cari Nama atau NIM..."
                class="border rounded-lg px-4 py-2 w-72">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-lg">
                Cari
            </button>

            @if(request('keyword'))
                <a href="{{ route('mahasiswa.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Reset
                </a>
            @endif

        </form>

        <a href="{{ route('mahasiswa.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
            + Tambah Mahasiswa
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full border border-gray-300">

            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">NIM</th>
                    <th class="px-4 py-3">Jurusan</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($mahasiswa as $mhs)

                <tr class="border-b hover:bg-gray-100">

                    <td class="text-center py-3">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $mhs->nama }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $mhs->nim }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $mhs->jurusan->nama_jurusan }}
                    </td>

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center py-5 text-gray-500">
                        Belum ada data mahasiswa.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection