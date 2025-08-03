@extends('layouts.main')

@section('content')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .gradient-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        th, td {
            white-space: nowrap;
            vertical-align: middle;
        }

        div.dataTables_wrapper {
            width: 100%;
            margin: 0 auto;
        }

        .dataTables_scrollBody {
            max-height: 400px;
            overflow-y: auto !important;
        }

        /* Scrollbar modern dan tipis */
        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 20px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(0, 0, 0, 0.4);
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.2) transparent;
        }

        .dt-button {
            margin-right: 8px;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .btn-icon:hover {
            opacity: 0.9;
        }

        .btn-warning {
            background-color: #f6c23e;
            border: none;
        }

        .btn-danger {
            background-color: #e74a3b;
            border: none;
        }

        .btn-info {
            background-color: #36b9cc;
            border: none;
        }

        /* Tambahkan spasi antar tombol */
        .btn-icon-spacing > *:not(:first-child) {
            margin-left: 10px;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="gradient-text">Data Guru</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Data Master</a></li>
            <li class="breadcrumb-item active">Data Guru</li>
        </ol>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-users"></i> Data Guru</span>
            <div>
                <a href="/data-guru/create" class="btn btn-warning btn-sm me-2">
                    <i class="fas fa-plus-circle"></i> Tambah Data
                </a>
                <a href="/data-guru/export-pdf" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="table_id" class="table table-bordered table-hover display nowrap" style="width:100%;">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>NUPTK</th>
                            <th>Jabatan</th>
                            <th>Masa Kerja</th>
                            <th>Mapel/Bidang Tugas</th>
                            <th>Opsi dan Notifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataGuru as $guru)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $guru->nm_lengkap }}</td>
                                <td>{{ $guru->no_induk_pegawai }}</td>
                                <td>{{ $guru->email }}</td>
                                <td>{{ $guru->nuptk ?? '-' }}</td>
                                <td>{{ $guru->jabatan }}</td>
                                <td>{{ $guru->masa_kerja }}</td>
                                <td>{{ $guru->mata_pelajaran }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center btn-icon-spacing">
                                        <a href="/data-guru/{{ $guru->id }}/edit" class="btn btn-icon btn-warning" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form id="delete-form-{{ $guru->id }}" action="/data-guru/{{ $guru->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-icon btn-danger swal-confirm" data-id="{{ $guru->id }}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @if ($guru->ajuan_nuptk === 'ya')
                                            <button class="btn btn-icon btn-info" title="Sedang Diajukan NUPTK" disabled>
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        @endif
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
    <script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#table_id').DataTable({
                scrollX: true,
                scrollY: '400px',
                scrollCollapse: true,
                paging: true,
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 0
                }
            });

            // SweetAlert2 confirm
            $('.swal-confirm').click(function () {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data guru tidak bisa dikembalikan!',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#e74a3b',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    backdrop: true,
                    customClass: {
                        popup: 'rounded shadow'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-form-' + id).submit();
                    }
                });
            });
        });
    </script>
@endsection
