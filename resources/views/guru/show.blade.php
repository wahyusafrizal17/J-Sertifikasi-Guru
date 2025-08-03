@extends('layouts.main')

@section('content')
<style>
    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(to right, #4e73df, #1cc88a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn i {
        margin-right: 4px;
    }

    .table th,
    .table td {
        vertical-align: middle !important;
    }

    .custom-switch-nuptk {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 8px;
    }

    .custom-switch-nuptk input[type="radio"] {
        accent-color: #1cc88a;
        transform: scale(1.2);
    }

    .custom-switch-nuptk .label {
        font-weight: 500;
        color: #4e73df;
    }

    .btn-close {
        background: none !important;
        box-shadow: none;
    }

    .btn-close::before {
        display: none !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                showDenyButton: true,
                confirmButtonText: 'OK',
                denyButtonText: 'Pesan',
            }).then((result) => {
                if (result.isDenied) {
                    window.location.href = "{{ url('/pesan') }}?nama={{ urlencode($guru->nm_lengkap) }}&email={{ urlencode($guru->email) }}&guru_id={{ $guru->id }}";
                }
            });
        });
    </script>
@endif

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="page-title">Detail Data Guru</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Data Master</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Data Guru</li>
    </ol>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-user-tie"></i> Data Guru</span>
        <div>
            {{-- GANTI INI --}}
            <button id="btn-laporan" class="btn btn-danger btn-sm m-1">
                <i class="fa fa-print"></i> Laporan PDF
            </button>
            <a href="/guru" class="btn btn-secondary btn-sm m-1">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body row">
        <div class="col-md-6">
            @foreach ([
                'nm_lengkap' => 'Nama Lengkap',
                'no_induk_pegawai' => 'NIK',
                'email' => 'Email',
                'nuptk' => 'NUPTK'
            ] as $field => $label)
                <div class="form-group">
                    <label>{{ $label }} <span class="text-danger">*</span></label>
                    <input type="{{ $field === 'email' ? 'email' : 'text' }}"
                        class="form-control" name="{{ $field }}"
                        value="{{ old($field, $guru->$field) }}" readonly>
                    @error($field)
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Jabatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan', $guru->jabatan) }}" readonly>
            </div>

            <div class="form-group">
                <label>Masa Kerja <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" class="form-control" name="masa_kerja" value="{{ old('masa_kerja', $guru->masa_kerja) }}" readonly>
                    <div class="input-group-append">
                        <span class="input-group-text">Tahun</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Mapel/Bidang Tugas <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="mata_pelajaran" value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}" readonly>
            </div>

            {{-- Form Ajuan NUPTK --}}
            <form id="ajuan-nuptk-form" action="{{ route('guru.update_ajuan', $guru->id) }}" method="POST">
                @csrf
                <div class="form-group mt-4">
                    <label class="d-block">Akan Diajukan NUPTK?</label>
                    <div class="custom-switch-nuptk">
                        <div>
                            <input type="radio" name="ajuan_nuptk" id="ajuan_tidak" value="tidak">
                            <label for="ajuan_tidak" class="label">Tidak</label>
                        </div>
                        <div>
                            <input type="radio" name="ajuan_nuptk" id="ajuan_ya" value="ya">
                            <label for="ajuan_ya" class="label">Ya</label>
                        </div>
                    </div>

                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Data Prestasi & Sertifikasi --}}
<div class="row mt-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-trophy"></i> Data Prestasi
            </div>
            <div class="card-body">
                @if ($guru->prestasis->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Prestasi</th>
                                    <th>Jenis</th>
                                    <th>Tanggal Perolehan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($guru->prestasis as $index => $prestasi)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $prestasi->nm_prestasi }}</td>
                                        <td>{{ ucfirst($prestasi->jenis_prestasi) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($prestasi->tgl_perolehan)->translatedFormat('d F Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Belum ada data prestasi.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-certificate"></i> Data Sertifikasi
            </div>
            <div class="card-body">
                @if ($guru->sertifikasis->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Sertifikasi</th>
                                    <th>Jenis</th>
                                    <th>Bidang</th>
                                    <th>Tgl Pembaruan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($guru->sertifikasis as $index => $sertifikasi)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $sertifikasi->nm_sertifikasi }}</td>
                                        <td>{{ ucfirst($sertifikasi->jenis_sertifikasi) }}</td>
                                        <td>{{ $sertifikasi->bidang_sertifikasi }}</td>
                                        <td>{{ \Carbon\Carbon::parse($sertifikasi->tgl_pembaruan)->translatedFormat('d F Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Belum ada data sertifikasi.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- JS Validasi Tombol Laporan --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const laporanBtn = document.getElementById("btn-laporan");

        laporanBtn.addEventListener("click", function (e) {
            const ya = document.getElementById("ajuan_ya").checked;
            const tidak = document.getElementById("ajuan_tidak").checked;

            if (!ya && !tidak) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Silakan pilih dulu apakah NUPTK akan diajukan atau tidak.',
                });
            } else {
                window.open("/guru/laporan/{{ $guru->id }}", "_blank");
            }
        });
    });
</script>
@endsection
