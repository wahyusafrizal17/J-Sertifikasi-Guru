<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PesanController extends Controller
{
    public function index()
    {
        $dataGuru = Guru::all();
        return view('pesan.index', [
            'dataGuru'  => $dataGuru
        ]);
    }

    public function kirimPesan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nm_lengkap'  => 'required',
            'email'       => 'required|email',
            'body_pesan'  => 'required',
        ], [
            'nm_lengkap.required'   => 'Form wajib diisi.',
            'email.required'        => 'Form wajib diisi.',
            'email.required'        => 'Masukan format email yang benar.',
            'body_pesan.required'   => 'Form wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $bodyPesan  = $request->body_pesan;

        Mail::raw($bodyPesan, function ($message) use ($email) {
            $message->to($email)
                ->subject('Pesan untuk Guru');
        });

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
