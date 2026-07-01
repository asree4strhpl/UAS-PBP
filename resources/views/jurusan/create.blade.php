<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jurusan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded shadow">

<h1 class="text-2xl font-bold mb-5">
Tambah Jurusan
</h1>

<form action="{{ route('jurusan.store') }}" method="POST">

@csrf

<input
type="text"
name="nama_jurusan"
placeholder="Nama Jurusan"
class="w-full border rounded p-2 mb-4">

<button
class="bg-blue-600 text-white px-4 py-2 rounded">

Simpan

</button>

</form>

</div>

</body>
</html>