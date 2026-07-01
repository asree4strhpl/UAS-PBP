<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalMahasiswa' => Mahasiswa::count(),
            'totalJurusan' => Jurusan::count(),
        ]);
    }
}