@extends('layouts.main')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Guru</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Guru</li>
        </ol>
    </div>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="row">
                <div class="col-6">
                    Edit Data
                </div>
                <div class="col-6">
                    <a href="/data-guru/" class="btn btn-warning float-right">Kembali</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <form action="/data-guru/{{ $guru->id }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf


                <div class="form-group">
                    <label for="nm_lengkap">Nama Lengkap <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="nm_lengkap"
                        value="{{ old('nm_lengkap', $guru->nm_lengkap) }}">
                    @error('nm_lengkap')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="no_induk_pegawai">Nomor Induk Pegawai <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="no_induk_pegawai"
                        value="{{ old('no_induk_pegawai', $guru->no_induk_pegawai) }}">
                    @error('no_induk_pegawai')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="name">Email <span style="color: red">*</span></label>
                    <input type="email" class="form-control" name="email" value="{{ old('email', $guru->email) }}">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="nuptk">NUPTK</label>
                    <input type="text" class="form-control" name="nuptk" value="{{ old('nuptk', $guru->nuptk) }}">
                    @error('nuptk')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="jabatan">Jabatan <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan', $guru->jabatan) }}">
                    @error('jabatan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="masa_kerja">Masa Kerja <span style="color: red">*</span></label>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" aria-label="Recipient's username"
                            aria-describedby="basic-addon2" name="masa_kerja"
                            value="{{ old('masa_kerja', $guru->masa_kerja) }}">
                        <div class="input-group-append">
                            <span class="input-group-text" id="basic-addon2">Tahun</span>
                        </div>
                        @error('masa_kerja')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="mata_pelajaran">Mata Pelajaran <span style="color: red">*</span></label>
                        <input type="text" class="form-control" name="mata_pelajaran"
                            value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}">
                        @error('mata_pelajaran')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary float-right">Update</button>
            </form>
        </div>
    </div>
@endsection
