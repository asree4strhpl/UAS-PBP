<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;

class MahasiswaController extends Controller
{
      public function index(Request $request)
{
    $keyword = $request->keyword;

    $mahasiswa = Mahasiswa::with('jurusan')
        ->when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('nim', 'like', "%{$keyword}%");
        })
        ->get();

    return view('mahasiswa.index', compact('mahasiswa', 'keyword'));
}
   public function create()
{
    $jurusans = Jurusan::all();

    return view('mahasiswa.create', compact('jurusans'));
}

  public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'nim' => 'required|unique:mahasiswas,nim',
        'jurusan_id' => 'required',
    ]);

    Mahasiswa::create([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'jurusan_id' => $request->jurusan_id,
    ]);

    return redirect()->route('mahasiswa.index')
                     ->with('success', 'Data berhasil ditambahkan.');

    Mahasiswa::create([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'jurusan_id' => $request->jurusan_id,
    ]);

    return redirect('/')->with('success', 'Data berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                 ->with('success', 'Data berhasil dihapus.');
    }

    public function edit($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $jurusans = Jurusan::all();

    return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'nim' => 'required|unique:mahasiswas,nim,' . $id,
        'jurusan_id' => 'required',
    ]);

    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->update([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'jurusan_id' => $request->jurusan_id,
    ]);

    return redirect()->route('mahasiswa.index')
                     ->with('success', 'Data mahasiswa berhasil diperbarui.');
}
}
