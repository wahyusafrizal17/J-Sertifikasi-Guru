<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\Sertifikasi;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $jumlahGuru = Guru::count();
        $jumlahPrestasi = Prestasi::count();
        $jumlahSertifikasi = Sertifikasi::count();

        return view('home', [
            'jumlahGuru'        => $jumlahGuru,
            'jumlahPrestasi'    => $jumlahPrestasi,
            'jumlahSertifikasi' => $jumlahSertifikasi,
        ]);
    }
}
