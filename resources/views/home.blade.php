@extends('layouts.main')

@section('content')
    <style>
        .dashboard-card {
            transition: transform 0.2s ease-in-out;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            text-decoration: none;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            opacity: 0.95;
        }

        .dashboard-icon {
            font-size: 2rem;
            margin-right: 0.75rem;
        }

        .dashboard-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .bg-gradient-primary {
            background: linear-gradient(to right, #4e73df, #1cc88a) !important;
        }
    </style>

    <!-- Header -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card bg-gradient-primary text-white shadow text-center py-4 px-3">
                <h4 class="mb-0" style="font-size: 1.3rem; font-weight: 600;">
                    SISTEM INFORMASI SERTIFIKASI GURU
                </h4>
            </div>
        </div>
    </div>

    <!-- Kartu Dashboard -->
    @if (auth()->user()->role->role == 'Administrator')
        <div class="row text-white">
            <div class="col-md-4 mb-3">
                <a href="/data-guru" class="dashboard-card d-block bg-primary text-white p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users dashboard-icon"></i>
                        <div>
                            <div class="dashboard-title">Jumlah Guru</div>
                            <div>{{ $jumlahGuru }} Guru</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="/data-prestasi" class="dashboard-card d-block bg-success text-white p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-trophy dashboard-icon"></i>
                        <div>
                            <div class="dashboard-title">Jumlah Prestasi</div>
                            <div>{{ $jumlahPrestasi }} Prestasi</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="/data-sertifikasi" class="dashboard-card d-block bg-warning text-white p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-certificate dashboard-icon"></i>
                        <div>
                            <div class="dashboard-title">Jumlah Sertifikasi</div>
                            <div>{{ $jumlahSertifikasi }} Sertifikasi</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    @else
        <div class="row text-white">
            <div class="col-md-6 mb-3">
                <a href="/guru" class="dashboard-card d-block bg-success text-white p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-graduate dashboard-icon"></i>
                        <div>
                            <div class="dashboard-title">Data Guru</div>
                            <div>{{ $jumlahGuru }} Guru</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="/pesan" class="dashboard-card d-block bg-warning text-white p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-envelope dashboard-icon"></i>
                        <div>
                            <div class="dashboard-title">Kirim Pesan</div>
                            <div>Kirim Pesan Pengajuan NUPTK</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    @endif

   <!-- Chart -->
<div class="row mt-4">
    <div class="col">
        <div class="card dashboard-card">
            <div class="card-header bg-light font-weight-bold">Grafik Data</div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="chart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('chart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Guru', 'Prestasi', 'Sertifikasi'],
                    datasets: [{
                        label: 'Jumlah Data',
                        data: [{{ $jumlahGuru }}, {{ $jumlahPrestasi }}, {{ $jumlahSertifikasi }}],
                        backgroundColor: [
                            'rgba(78, 115, 223, 0.7)',
                            'rgba(40, 167, 69, 0.7)',
                            'rgba(255, 193, 7, 0.7)'
                        ],
                        borderColor: [
                            'rgba(78, 115, 223, 1)',
                            'rgba(40, 167, 69, 1)',
                            'rgba(255, 193, 7, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        });
    </script>
@endsection
