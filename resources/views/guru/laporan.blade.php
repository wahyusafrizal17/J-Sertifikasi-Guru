<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kop Surat SMKS Dharma Pertiwi</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            margin: 10px 30px 30px 30px;
        }

        .kop-logo {
            width: 90px;
            margin-top: 20px;
        }

        .text-header div {
            margin: 0;
            line-height: 1.2;
            font-size: 13px;
        }

        .text-header .dinas {
            font-weight: bold;
            font-size: 15px;
        }

        .text-header .nama-sekolah {
            font-weight: bold;
            font-size: 20px;
            margin: 5px 0;
        }

        .text-header .kompetensi,
        .text-header .alamat {
            font-size: 11.5px;
            line-height: 1.2;
        }

        .garis-atas {
            border-top: 3px solid black;
            margin-top: -25px;
        }

        .garis-bawah {
            border-top: 1px solid black;
            margin-bottom: 15px;
        }

        h4 {
            text-align: center;
            margin: 30px 0 15px 0;
        }

        .info {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .info td {
            padding: 5px;
            vertical-align: top;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        th,
        td {
            padding: 5px;
        }

        .no-border {
            border: none !important;
        }
    </style>
</head>

<body>
    <div class="kop-surat">
        <table class="no-border">
            <tr class="no-border">
                <td style="width: 100px;" class="no-border">
                    <img src="data:image/png;base64,{{ $logoWilayah }}" alt="Logo Jawa Barat" class="kop-logo">
                </td>
                <td class="text-header no-border" style="text-align:center;">
                    <div class="prov">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
                    <div class="dinas">DINAS PENDIDIKAN</div>
                    <div class="cabang">CABANG DINAS PENDIDIKAN WILAYAH VI</div>
                    <div class="nama-sekolah">SMKS DHARMA PERTIWI</div>
                    <div class="kompetensi">
                        KK: Otomatisasi Tata Kelola Perkantoran, Teknik Komputer dan Jaringan,<br>
                        Akomodasi Perhotelan, Bisnis Konstruksi dan Properti
                    </div>
                    <div class="alamat">
                        Jl. Raya Purwakarta Ds. Campakamekar Kec. Padalarang Kab. Bandung Barat<br>
                        Kode Pos: 40553 Telp. (022) 86811660 E-mail: smkdharmapertiwi@yahoo.com
                    </div>
                </td>
                <td style="width: 100px;" class="no-border">
                    <img src="data:image/png;base64,{{ $logoSekolah }}" alt="Logo SMK Dharma Pertiwi" class="kop-logo">
                </td>
            </tr>
        </table>

        <div class="garis-atas"></div>
        <div class="garis-bawah"></div>

        <div style="text-align:center; margin-top: -3px; margin-bottom: -5px;">
            <div class="dinas"><b>DATA PENGAJUAN NUPTK</b></div>
            <div class="dinas"><b>SMK DHARMA PERTIWI</b></div>
            <div class="dinas"><b>TAHUN AJARAN 2024/2025</b></div>
        </div>
    </div>

    <!-- Info Guru -->
    <table class="info">
        <tr>
            <td><strong>Nama Guru</strong></td>
            <td>: {{ $data->nm_lengkap }}</td>
        </tr>
        <tr>
            <td><strong>NIK</strong></td>
            <td>: {{ $data->no_induk_pegawai }}</td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>: {{ $data->email }}</td>
        </tr>
        <tr>
            <td><strong>NUPTK</strong></td>
            <td>: {{ $data->nuptk }}</td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: {{ $data->jabatan }}</td>
        </tr>
        <tr>
            <td><strong>Masa Kerja</strong></td>
            <td>: {{ $data->masa_kerja }}</td>
        </tr>
        <tr>
            <td><strong>Mapel/Bidang Tugas</strong></td>
            <td>: {{ $data->mata_pelajaran ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Status Pengajuan NUPTK</strong></td>
            <td>:
                @php
                    $ajuan = strtolower($data->ajuan_nuptk);
                @endphp

                @if($ajuan === 'ya')
                    Akan Diajukan
                @elseif($ajuan === 'tidak')
                    Tidak Diajukan
                @else
                    Belum Ditentukan
                @endif
            </td>
        </tr>
    </table>

    <!-- Data Prestasi -->
    <h4>Data Prestasi</h4>
    @if ($data->prestasis->count())
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Prestasi</th>
                    <th>Jenis</th>
                    <th style="width: 150px;">Tanggal Perolehan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->prestasis as $index => $prestasi)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $prestasi->nm_prestasi }}</td>
                        <td>{{ ucfirst($prestasi->jenis_prestasi) }}</td>
                        <td>{{ \Carbon\Carbon::parse($prestasi->tgl_perolehan)->translatedFormat('d F Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p><em>Tidak ada data prestasi.</em></p>
    @endif

    <!-- Data Sertifikasi -->
    <h4>Data Sertifikasi</h4>
    @if ($data->sertifikasis->count())
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Sertifikasi</th>
                    <th>Jenis</th>
                    <th>Bidang</th>
                    <th style="width: 150px;">Tgl Pembaruan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->sertifikasis as $index => $sertifikasi)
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
    @else
        <p><em>Tidak ada data sertifikasi.</em></p>
    @endif

    <!-- Tanda Tangan -->
    <div style="margin-top: 40px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 65%; border: none;"></td>
                <td style="width: 35%; border: none; text-align: left;">
                    <div>Bandung Barat, {{ ucwords(\Carbon\Carbon::now()->translatedFormat('d F Y')) }}</div>
                    <div>Kepala SMKS Dharma Pertiwi</div><br><br><br><br>
                    <b>Dr. NIA KURNIASIH M.Pd., Gr.</b>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
