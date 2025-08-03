<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GuruController extends Controller
{
    public function index()
    {
        $dataGuru = Guru::orderBy('id', 'DESC')->get();
        return view('guru.index', [
            'dataGuru'  => $dataGuru
        ]);
    }

    public function show($id)
    {
        $guru = Guru::with(['prestasis', 'sertifikasis'])->find($id);
        return view('guru.show', [
            'guru'  => $guru
        ]);
    }

    public function laporanPdf($id)
    {
        $logoSekolahPath    = storage_path('/app/public/kop-surat/logo_sekolah.png');
        $logoSekolah        = base64_encode(file_get_contents($logoSekolahPath));

        $logoWilayahPath    = storage_path('/app/public/kop-surat/logo_wilayah.png');
        $logoWilayah        = base64_encode(file_get_contents($logoWilayahPath));

        $data   = Guru::with(['prestasis', 'sertifikasis'])->find($id);
        $pdf  = new Dompdf();
        $html = view('guru.laporan', compact('data', 'logoSekolah', 'logoWilayah'));
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();
        $pdf->stream('laporan-guru-' . $data->nm_lengkap . '.pdf');
        exit();
    }

    /**
     * Simpan status pengajuan NUPTK dari Kepala Sekolah
     */
    public function ajuanNUPTK(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        // Validasi nilai radio harus 'ya' atau 'tidak'
        $request->validate([
            'ajuan_nuptk' => 'required|in:ya,tidak',
        ]);

        $guru->ajuan_nuptk = $request->input('ajuan_nuptk');
        $guru->save();

        return redirect()->back()->with('success', 'Status pengajuan NUPTK berhasil diperbarui.');
    }
}
