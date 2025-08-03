@extends('layouts.main')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Sertifikasi</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Sertifikasi</li>
        </ol>
    </div>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="row">
                <div class="col-6">
                    Tambah Data
                </div>
                <div class="col-6">
                    <a href="/data-sertifikasi/" class="btn btn-warning float-right">Kembali</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <form action="/data-sertifikasi/{{ $sertifikasi->id }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf

                <div class="form-group">
                    <label for="guru_id">Nama Guru <span style="color: red">*</span></label>
                    <select name="guru_id" id="guru_id" class="form-control">
                        <option value=""> -- Pilih Nama Guru -- </option>
                        @foreach ($dataGuru as $guru)
                            <option value="{{ $guru->id }}"
                                {{ old('guru_id', $sertifikasi->guru_id ?? '') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nm_lengkap }}
                            </option>
                        @endforeach
                    </select>
                    @error('guru_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="nm_sertifikasi">Nama Sertifikasi <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="nm_sertifikasi"
                        value="{{ old('nm_sertifikasi', $sertifikasi->nm_sertifikasi) }}">
                    @error('nm_sertifikasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="jenis_sertifikasi">Jenis Sertifikasi <span style="color: red">*</span></label>
                    <select name="jenis_sertifikasi" id="jenis_sertifikasi" class="form-control">
                        <option value="">-- Pilih Jenis Sertifikasi -- </option>
                        <option value="pendidikan"
                            {{ old('jenis_sertifikasi', $sertifikasi->jenis_sertifikasi ?? '') == 'pendidikan' ? 'selected' : '' }}>
                            Pendidikan</option>
                        <option value="profesi"
                            {{ old('jenis_sertifikasi', $sertifikasi->jenis_sertifikasi ?? '') == 'profesi' ? 'selected' : '' }}>
                            Profesi</option>
                        <option value="keahlian khusus"
                            {{ old('jenis_sertifikasi', $sertifikasi->jenis_sertifikasi ?? '') == 'keahlian khusus' ? 'selected' : '' }}>
                            Keahlian Khusus</option>
                    </select>
                    @error('jenis_sertifikasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bidang_sertifikasi">Bidang Sertifikasi <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="bidang_sertifikasi"
                        value="{{ old('bidang_sertifikasi', $sertifikasi->bidang_sertifikasi) }}">
                    @error('bidang_sertifikasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="date">Tanggal Pembaruan<span style="color: red">*</span></label>
                    <input type="date" class="form-control" name="tgl_pembaruan"
                        value="{{ old('tgl_pembaruan', $sertifikasi->tgl_pembaruan) }}">
                    @error('tgl_pembaruan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary float-right">Update</button>
            </form>
        </div>
    </div>
@endsection
