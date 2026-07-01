<form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">

    @csrf
    @method('PUT')

<input
type="text"
name="nama_jurusan"
value="{{ $jurusan->nama_jurusan }}"
class="w-full border rounded p-2 mb-4">

<button
class="bg-blue-600 text-white px-4 py-2 rounded">

Update

</button>

</form>