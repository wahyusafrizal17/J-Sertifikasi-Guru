<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UpdateProfileController extends Controller
{
    public function index()
    {
        $profile = Auth::user();
        return view('profile.index', [
            'profile'  => $profile
        ]);
    }

    public function update(Request $request)
    {
        $profile = Auth::user();

        // Rule dasar
        $rules = [
            'name'      => 'required',
            'email'     => 'required|email|unique:users,email,' . $profile->id,
            'username'  => 'required|unique:users,username,' . $profile->id,
        ];

        $messages = [
            'name.required'       => 'Form tidak boleh kosong!',
            'email.required'      => 'Form tidak boleh kosong!',
            'email.unique'        => 'Email sudah digunakan!',
            'username.required'   => 'Form tidak boleh kosong!',
            'username.unique'     => 'Username sudah digunakan!',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Ambil hanya data yang diperlukan
        $data = $request->only('name', 'email', 'username');

        // Jika password diisi, update juga
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $profile->update($data);

        return redirect()->back()->with('success', 'Berhasil memperbarui profil!');
    }
}
