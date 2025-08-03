@extends('layouts.main')

@section('content')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        th, td {
            white-space: nowrap !important;
            vertical-align: middle;
        }

        .dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-warning, .btn-danger {
            font-weight: 600;
        }

        .card-header i {
            margin-right: 8px;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="page-title">Data Sertifikasi</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Sertifikasi</li>
        </ol>
    </div>

    @if (session()->has('success'))
        <div class="card bg-success text-white my-2">
            <div class="card-body">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-certificate"></i> Data Sertifikasi</span>
            <a href="/data-sertifikasi/create" class="btn btn-warning btn-sm">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="table_id" class="table table-bordered table-hover table-striped table-condensed display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Nama Sertifikasi</th>
                            <th>Jenis Sertifikasi</th>
                            <th>Bidang Sertifikasi</th>
                            <th>Tgl. Pembaruan</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataSertifikasi as $sertifikasi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $sertifikasi->guru->nm_lengkap }}</td>
                                <td>{{ $sertifikasi->nm_sertifikasi }}</td>
                                <td>{{ $sertifikasi->jenis_sertifikasi }}</td>
                                <td>{{ $sertifikasi->bidang_sertifikasi }}</td>
                                <td>{{ \Carbon\Carbon::parse($sertifikasi->tgl_perolehan)->translatedFormat('d M Y') }}</td>
                                <td class="text-center">
                                    <div style="display: flex; justify-content: center; gap: 8px;">
                                        <a href="/data-sertifikasi/{{ $sertifikasi->id }}/edit" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form id="delete-form-{{ $sertifikasi->id }}" action="/data-sertifikasi/{{ $sertifikasi->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm swal-confirm"
                                                data-form="delete-form-{{ $sertifikasi->id }}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#table_id').DataTable({
                scrollX: true,
                autoWidth: false,
                columnDefs: [
                    { targets: '_all', className: 'dt-nowrap' }
                ]
            });

            // Optional: to adjust after layout
            setTimeout(function () {
                $('#table_id').DataTable().columns.adjust();
            }, 300);
        });
    </script>
@endsection
