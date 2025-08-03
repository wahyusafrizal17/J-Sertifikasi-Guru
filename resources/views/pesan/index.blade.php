@extends('layouts.main')

@section('content')
    <!-- Tambahkan CSS jika perlu -->
    <style>
        .gradient-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-header {
            background-color: #4e73df;
            color: white;
            font-weight: 600;
        }

        .card-header i {
            margin-right: 8px;
        }

        .form-group label {
            font-weight: 600;
        }

        .btn-primary {
            padding: 0.5rem 1.5rem;
            font-weight: 600;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="gradient-text">Kirim Pesan</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Tindakan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pesan</li>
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
        <div class="card-header d-flex align-items-center">
            <i class="fas fa-paper-plane"></i> Kirim Pesan ke Guru
        </div>

        <div class="card-body">
            <form action="/pesan" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="nm_lengkap">Pilih Nama Guru <span class="text-danger">*</span></label>
                            <select name="nm_lengkap" class="form-control js-example-basic-single" id="nm_lengkap" required>
                                <option value=""> -- Pilih Guru -- </option>
                                @foreach ($dataGuru as $guru)
                                    <option value="{{ $guru->id }}" data-email="{{ $guru->email }}"
                                        {{ request('guru_id') == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->nm_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            @error('nm_lengkap')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label for="email">Alamat Email Guru <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="{{ request('email') }}" readonly>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group h-100 d-flex flex-column">
                            <label for="body_pesan">Isi Bodi Pesan <span class="text-danger">*</span></label>
                            <textarea name="body_pesan" id="body_pesan" class="form-control flex-grow-1" rows="6" required></textarea>
                            @error('body_pesan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Select2 JS -->
    <script>
        $(document).ready(function () {
            $('.js-example-basic-single').select2();

            // Update email saat guru dipilih
            $('#nm_lengkap').on('change', function () {
                var email = $(this).find(':selected').data('email');
                $('#email').val(email || '');
            });

            // Jika guru sudah terpilih saat page load, isi email
            var selectedOption = $('#nm_lengkap option:selected');
            if (selectedOption.val()) {
                $('#email').val(selectedOption.data('email') || '');
            }
        });
    </script>
@endsection
