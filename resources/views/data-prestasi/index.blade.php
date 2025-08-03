@extends('layouts.main')

@section('content')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        th {
            white-space: nowrap;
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

        .card-header i {
            margin-right: 8px;
        }

        .btn-warning {
            font-weight: 600;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="page-title">Data Prestasi</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Prestasi</li>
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
            <span><i class="fas fa-trophy"></i> Data Prestasi</span>
            <a href="/data-prestasi/create" class="btn btn-warning">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>

        <div class="card-body">
            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Nama Prestasi</th>
                        <th>Jenis Prestasi</th>
                        <th>Tgl. Perolehan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataPrestasi as $prestasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $prestasi->guru->nm_lengkap }}</td>
                            <td>{{ $prestasi->nm_prestasi }}</td>
                            <td>{{ $prestasi->jenis_prestasi }}</td>
                            <td>{{ \Carbon\Carbon::parse($prestasi->tgl_perolehan)->translatedFormat('d M Y') }}</td>
                            <td>
                                <a href="/data-prestasi/{{ $prestasi->id }}/edit" class="btn btn-warning btn-sm">
                                    <i class="fa fa-pencil-square"></i>
                                </a>
                                <form id="{{ $prestasi->id }}" action="/data-prestasi/{{ $prestasi->id }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm swal-confirm" data-form="{{ $prestasi->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#table_id').DataTable({
                scrollX: true
            });
        });
    </script>
@endsection
