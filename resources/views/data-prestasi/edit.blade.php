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
                    Tambah Data
                </div>
                <div class="col-6">
                    <a href="/data-prestasi/" class="btn btn-warning float-right">Kembali</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <form action="/data-prestasi/{{ $prestasi->id }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf

                <div class="form-group">
                    <label for="guru_id">Nama Guru <span style="color: red">*</span></label>
                    <select name="guru_id" id="guru_id" class="form-control">
                        <option value=""> -- Pilih Nama Guru -- </option>
                        @foreach ($dataGuru as $guru)
                            <option value="{{ $guru->id }}"
                                {{ old('guru_id', $prestasi->guru_id ?? '') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nm_lengkap }}
                            </option>
                        @endforeach
                    </select>
                    @error('guru_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="nm_prestasi">Nama Prestasi <span style="color: red">*</span></label>
                    <input type="text" class="form-control" name="nm_prestasi"
                        value="{{ old('nm_prestasi', $prestasi->nm_prestasi) }}">
                    @error('nm_prestasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="jenis_prestasi">Jenis Prestasi <span style="color: red">*</span></label>
                    <select name="jenis_prestasi" id="jenis_prestasi" class="form-control">
                        <option value="">-- Pilih Jenis Prestasi -- </option>
                        <option value="akademik"
                            {{ old('jenis_prestasi', $prestasi->jenis_prestasi ?? '') == 'akademik' ? 'selected' : '' }}>
                            Akademik</option>
                        <option value="non-akademik"
                            {{ old('jenis_prestasi', $prestasi->jenis_prestasi ?? '') == 'non-akademik' ? 'selected' : '' }}>
                            Non Akademik</option>
                    </select>
                    @error('jenis_prestasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="date">Tanggal Perolehan<span style="color: red">*</span></label>
                    <input type="date" class="form-control" name="tgl_perolehan"
                        value="{{ old('tgl_perolehan', $prestasi->tgl_perolehan) }}">
                    @error('tgl_perolehan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary float-right">Update</button>
            </form>
        </div>
    </div>
@endsection
