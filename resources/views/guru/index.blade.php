@extends('layouts.main')

@section('content')
    <!-- Tambahkan CSS DataTables + FixedColumns -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">

    <style>
        th, td {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        .dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .gradient-text {
            background: linear-gradient(to right, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .card-header i {
            margin-right: 8px;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 gradient-text">Data Guru</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Guru</li>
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
        <div class="card-header bg-primary text-white">
            <i class="fas fa-users"></i> Data Guru
        </div>
        <div class="card-body">
            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed nowrap" style="width: 100%">
                <thead>
                    <tr>
                        <th class="text-left">No</th>
                        <th class="text-left">Nama Lengkap</th>
                        <th class="text-left">NIK</th>
                        <th class="text-left">Email</th>
                        <th class="text-left">NUPTK</th>
                        <th class="text-left">Jabatan</th>
                        <th class="text-left">Masa Kerja</th>
                        <th class="text-left">Mapel/Bidang Tugas</th>
                        <th class="text-left">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataGuru as $guru)
                        <tr>
                            <td class="text-left">{{ $loop->iteration }}</td>
                            <td class="text-left">{{ $guru->nm_lengkap }}</td>
                            <td class="text-left">{{ $guru->no_induk_pegawai }}</td>
                            <td class="text-left">{{ $guru->email }}</td>
                            <td class="text-left">{{ $guru->nuptk ?? '-' }}</td>
                            <td class="text-left">{{ $guru->jabatan }}</td>
                            <td class="text-left">{{ $guru->masa_kerja }}</td>
                            <td class="text-left">{{ $guru->mata_pelajaran }}</td>
                            <td class="text-left">
                                <a href="/guru/{{ $guru->id }}" class="btn btn-success">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambahkan JS DataTables -->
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

            // Optional: agar kolom otomatis menyesuaikan ulang lebar
            setTimeout(() => {
                $('#table_id').DataTable().columns.adjust().draw();
            }, 300);
        });
    </script>
@endsection
