<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DataSertifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataSertifikasi = Sertifikasi::with('guru')->orderBy('id', 'DESC')->get();
        return view('data-sertifikasi.index', [
            'dataSertifikasi'  => $dataSertifikasi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dataGuru = Guru::all();
        return view('data-sertifikasi.create', [
            'dataGuru'  => $dataGuru
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nm_sertifikasi'       => 'required',
            'jenis_sertifikasi'    => 'required',
            'bidang_sertifikasi'   => 'required',
            'tgl_pembaruan'        => 'required|date',
            'guru_id'              => 'required'
        ], [
            'nm_sertifikasi.required'      => 'Form wajib diisi.',
            'jenis_sertifikasi.required'   => 'Form wajib diisi.',
            'bidang_sertifikasi.required'  => 'Form wajib diisi.',
            'tgl_pembaruan.date'           => 'Masukkan format tanggal.',
            'guru_id'                      => 'Pilih nama guru.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Sertifikasi::create([
            'nm_sertifikasi'       => $request->nm_sertifikasi,
            'jenis_sertifikasi'    => $request->jenis_sertifikasi,
            'bidang_sertifikasi'   => $request->bidang_sertifikasi,
            'tgl_pembaruan'        => $request->tgl_pembaruan,
            'guru_id'              => $request->guru_id
        ]);

        return redirect('/data-sertifikasi')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sertifikasi = Sertifikasi::with('guru')->find($id);
        $dataGuru = Guru::all();
        return view('data-sertifikasi.edit', [
            'sertifikasi'   => $sertifikasi,
            'dataGuru'      => $dataGuru
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sertifikasi = Sertifikasi::find($id);
        $validator = Validator::make($request->all(), [
            'nm_sertifikasi'       => 'required',
            'jenis_sertifikasi'    => 'required',
            'bidang_sertifikasi'   => 'required',
            'tgl_pembaruan'        => 'required|date',
            'guru_id'              => 'required'
        ], [
            'nm_sertifikasi.required'      => 'Form wajib diisi.',
            'jenis_sertifikasi.required'   => 'Form wajib diisi.',
            'bidang_sertifikasi.required'  => 'Form wajib diisi.',
            'tgl_pembaruan.date'           => 'Masukkan format tanggal.',
            'guru_id'                      => 'Pilih nama guru.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $sertifikasi->update([
            'nm_sertifikasi'       => $request->nm_sertifikasi,
            'jenis_sertifikasi'    => $request->jenis_sertifikasi,
            'bidang_sertifikasi'   => $request->bidang_sertifikasi,
            'tgl_pembaruan'        => $request->tgl_pembaruan,
            'guru_id'              => $request->guru_id
        ]);

        return redirect('/data-sertifikasi')->with('success', 'Data berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sertifikasi = Sertifikasi::find($id);
        $sertifikasi->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}