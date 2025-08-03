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

    .kop-surat {
        margin-top: 1px;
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
        font-weight: bold;
        margin: -6px 0 12px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
        font-size: 10px;
    }

    table th,
    table td {
        border: 1px solid #000;
        padding: 6px 8px;
    }

    th {
        background-color: #f2f2f2;
        text-align: center;
    }

    td {
        vertical-align: top;
    }

    .text-left {
        text-align: left;
    }

    #table_id th:first-child,
    #table_id td:first-child {
        width: 30px;
        text-align: center;
    }

    .ttd-info {
        font-size: 12px;
        font-family: 'Times New Roman', Times, serif;
        line-height: 1.5;
    }

    .ttd-kepala {
        text-align: left;
        font-size: 12px;
        font-family: 'Times New Roman', Times, serif;
    }

    .ttd-kepala b {
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    </style>
</head>

<body>
    <div class="kop-surat">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="width: 100px; border: none;">
                    <img src="data:image/png;base64,{{ $logoWilayah }}" alt="Logo Jawa Barat" class="kop-logo">
                </td>
                <td class="text-header" style="border: none; text-align:center;">
                    <div class="prov" style="border: none;">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
                    <div class="dinas" style="border: none;">DINAS PENDIDIKAN</div>
                    <div class="cabang" style="border: none;">CABANG DINAS PENDIDIKAN WILAYAH VI</div>
                    <div class="nama-sekolah" style="border: none;">SMKS DHARMA PERTIWI</div>
                    <div class="kompetensi" style="border: none;">
                        KK: Otomatisasi Tata Kelola Perkantoran, Teknik Komputer dan Jaringan,<br>
                        Akomodasi Perhotelan, Bisnis Konstruksi dan Properti
                    </div>
                    <div class="alamat" style="border: none;">
                        Jl. Raya Purwakarta Ds. Campakamekar Kec. Padalarang Kab. Bandung Barat<br>
                        Kode Pos: 40553 Telp. (022) 86811660 E-mail: smkdharmapertiwi@yahoo.com
                    </div>
                </td>
                <td style="width: 100px; border: none; border: none;">
                    <img src="data:image/png;base64,{{ $logoSekolah }}" alt="Logo SMK Dharma Pertiwi" class="kop-logo">
                </td>
            </tr>
        </table>

        <div class="garis-atas"></div>
        <div class="garis-bawah"></div>
    </div>

<h4>DAFTAR DATA GURU<br>SMKS DHARMA PERTIWI<br>TAHUN AJARAN 2024/2025</h4>

    <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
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

            </tr>
        </thead>
        <tbody>
            @foreach ($data as $guru)
            <tr>
                <td class="text-left">{{ $loop->iteration }}</td>
                <td class="text-left">{{ $guru->nm_lengkap }}</td>
                <td class="text-left">{{ $guru->no_induk_pegawai }}</td>
                <td class="text-left">{{ $guru->email }}</td>
                <td class="text-left">{{ $guru->nuptk ?? '-' }}</td>
                <td class="text-left">{{ $guru->jabatan }}</td>
                <td class="text-left">{{ $guru->masa_kerja }}</td>
                <td class="text-left">{{ $guru->mata_pelajaran }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%" cellspacing="0" cellpadding="0"
        style="margin-top: 30px; border: none; border-collapse: collapse;">
        <tr style="border: none;">
            <td style="width: 70%; border: none;"></td>
            <td style="width: 30%; text-align: left; border: none;"> <!--Posisi Kanan Kiri ttd-->
                <div class="ttd-info">Bandung Barat, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div class="ttd-info">Kepala SMKS Dharma Pertiwi</div><br><br><br>
                <div style="font-weight: bold; white-space: nowrap;">
                    Dr. NIA KURNIASIH, M.Pd., Gr.
                </div>
            </td>
        </tr>
    </table>

    <!--<div style="text-align: right; margin-top: 20px;">
    Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>-->

</html>
