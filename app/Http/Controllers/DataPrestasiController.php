<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DataPrestasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataPrestasi = Prestasi::with('guru')->orderBy('id', 'DESC')->get();
        return view('data-prestasi.index', [
            'dataPrestasi'  => $dataPrestasi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dataGuru = Guru::all();
        return view('data-prestasi.create', [
            'dataGuru'  => $dataGuru
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nm_prestasi'       => 'required',
            'jenis_prestasi'    => 'required',
            'tgl_perolehan'     => 'required|date',
            'guru_id'           => 'required'
        ], [
            'nm_prestasi.required'      => 'Form wajib diisi.',
            'jenis_prestasi.required'   => 'Form wajib diisi.',
            'tgl_perolehan.required'    => 'Form wajib diisi.',
            'tgl_perolehan.date'        => 'Masukkan format tanggal.',
            'guru_id'                   => 'Pilih nama guru.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Prestasi::create([
            'nm_prestasi'       => $request->nm_prestasi,
            'jenis_prestasi'    => $request->jenis_prestasi,
            'tgl_perolehan'     => $request->tgl_perolehan,
            'guru_id'           => $request->guru_id
        ]);

        return redirect('/data-prestasi')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $prestasi = Prestasi::find($id);
        $dataGuru = Guru::all();
        return view('data-prestasi.edit', [
            'prestasi'  => $prestasi,
            'dataGuru'  => $dataGuru
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $prestasi = Prestasi::find($id);
        $validator = Validator::make($request->all(), [
            'nm_prestasi'       => 'required',
            'jenis_prestasi'    => 'required',
            'tgl_perolehan'     => 'required|date',
            'guru_id'           => 'required'
        ], [
            'nm_prestasi.required'      => 'Form wajib diisi.',
            'jenis_prestasi.required'   => 'Form wajib diisi.',
            'tgl_perolehan.required'    => 'Form wajib diisi.',
            'tgl_perolehan.date'        => 'Masukkan format tanggal.',
            'guru_id'                   => 'Pilih nama guru.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $prestasi->update([
            'nm_prestasi'       => $request->nm_prestasi,
            'jenis_prestasi'    => $request->jenis_prestasi,
            'tgl_perolehan'     => $request->tgl_perolehan,
            'guru_id'           => $request->guru_id,
        ]);

        return redirect('/data-prestasi')->with('success', 'Data berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prestasi = Prestasi::find($id);
        $prestasi->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}