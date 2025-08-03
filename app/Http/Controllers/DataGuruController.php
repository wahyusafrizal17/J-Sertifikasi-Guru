<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DataGuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataGuru = Guru::orderBy('id', 'DESC')->get();
        return view('data-guru.index', [
            'dataGuru'  => $dataGuru
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('data-guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nm_lengkap'        => 'required',
            'no_induk_pegawai'  => 'required|unique:gurus',
            'email'             => 'required|unique:gurus',
            'nuptk'             => 'nullable',
            'jabatan'           => 'required',
            'masa_kerja'        => 'required|numeric',
            'mata_pelajaran'    => 'required',
        ], [
            'nm_lengkap.required'           => 'Form wajib diisi.',
            'no_induk_pegawai.required'     => 'Form wajib diisi.',
            'no_induk_pegawai.unique'       => 'No induk pegawai tidak boleh sama.',
            'email.required'                => 'Form wajib diisi.',
            'email.unique'                  => 'Email tidak boleh sama.',
            'nuptk.required'                => 'Form wajib diisi.',
            'jabatan.required'              => 'Form wajib diisi.',
            'masa_kerja.required'           => 'Form wajib diisi.',
            'masa_kerja.numeric'            => 'Format salah, masukkan angka.',
            'mata_pelajaran.required'       => 'Form wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Guru::create([
            'nm_lengkap'        => $request->nm_lengkap,
            'no_induk_pegawai'  => $request->no_induk_pegawai,
            'email'             => $request->email,
            'nuptk'             => $request->nuptk,
            'jabatan'           => $request->jabatan,
            'masa_kerja'        => $request->masa_kerja,
            'mata_pelajaran'    => $request->mata_pelajaran,
        ]);

        return redirect('/data-guru')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $guru = Guru::find($id);
        return view('data-guru.edit', [
            'guru'  => $guru
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'nm_lengkap'        => 'required',
            'no_induk_pegawai'  => 'required|unique:gurus,no_induk_pegawai,' . $id,
            'email'             => 'required|unique:gurus,email,' . $id,
            'nuptk'             => 'nullable',
            'jabatan'           => 'required',
            'masa_kerja'        => 'required|numeric',
            'mata_pelajaran'    => 'required',
        ], [
            'nm_lengkap.required'           => 'Form wajib diisi.',
            'no_induk_pegawai.required'     => 'Form wajib diisi.',
            'no_induk_pegawai.unique'       => 'No induk pegawai tidak boleh sama.',
            'email.required'                => 'Form wajib diisi.',
            'email.unique'                  => 'Email tidak boleh sama.',
            'nuptk.required'                => 'Form wajib diisi.',
            'jabatan.required'              => 'Form wajib diisi.',
            'masa_kerja.required'           => 'Form wajib diisi.',
            'masa_kerja.numeric'            => 'Format salah, masukkan angka.',
            'mata_pelajaran.required'       => 'Form wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $guru->update([
            'nm_lengkap'        => $request->nm_lengkap,
            'no_induk_pegawai'  => $request->no_induk_pegawai,
            'email'             => $request->email,
            'nuptk'             => $request->nuptk,
            'jabatan'           => $request->jabatan,
            'masa_kerja'        => $request->masa_kerja,
            'mata_pelajaran'    => $request->mata_pelajaran,
        ]);

        return redirect('/data-guru')->with('success', 'Data berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $guru = Guru::find($id);
        $guru->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    public function exportPdf()
    {
        $data = Guru::orderBy('id', 'DESC')->get();
        $logoSekolahPath    = storage_path('/app/public/kop-surat/logo_sekolah.png');
        $logoSekolah        = base64_encode(file_get_contents($logoSekolahPath));

        $logoWilayahPath    = storage_path('/app/public/kop-surat/logo_wilayah.png');
        $logoWilayah        = base64_encode(file_get_contents($logoWilayahPath));

        $pdf  = new Dompdf();
        $html = view('data-guru.export-pdf', compact('data', 'logoSekolah', 'logoWilayah'));
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();
        $pdf->stream('laporan-data-guru.pdf');
        exit();
    }
}
