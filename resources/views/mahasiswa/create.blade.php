<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">

    <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">
        Tambah Mahasiswa
    </h1>

   <form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

        <div class="mb-4">
            <label class="block mb-2">Nama</label>
            <input type="text" name="nama"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">NIM</label>
            <input type="text" name="nim"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Jurusan</label>

            <select name="jurusan_id"
                class="w-full border rounded-lg p-2">

                <option value="">-- Pilih Jurusan --</option>

                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}">
                        {{ $jurusan->nama_jurusan }}
                    </option>
                @endforeach

            </select>
        </div>

        <button
            class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Simpan
        </button>

    </form>

</div>

</body>
</html>