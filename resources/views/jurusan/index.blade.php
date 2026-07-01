<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white shadow rounded-lg p-6">

    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold">Data Jurusan</h1>

        <a href="{{ route('jurusan.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            + Tambah
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    <table class="w-full border">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="p-3">No</th>
                <th>Nama Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($jurusans as $jurusan)

        <tr class="border-b">
            <td class="text-center p-3">{{ $loop->iteration }}</td>

            <td>{{ $jurusan->nama_jurusan }}</td>

           <td class="text-center">
        <div class="flex justify-center gap-3">
            <a href="{{ route('jurusan.edit', $jurusan->id) }}"
                class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                Edit
            </a>

            <form action="{{ route('jurusan.destroy', $jurusan->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Hapus data?')"
                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                    Hapus
                </button>
            </form>
        </div>
    </td>

        </tr>

        @empty

        <tr>
            <td colspan="3" class="text-center p-4">
                Belum ada data
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>