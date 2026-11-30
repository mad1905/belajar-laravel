<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Laporan Inventaris Laboratorium</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 14px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; text-align: left; }
        .data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .total-row { background-color: #d9edf7; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 35px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
<div class="kop-surat">
    <h2>Unit Pelaksana Teknis Laboratorium Komputer</h2>
    <h4>Program Studi Teknik Informatika — Laporan Rekapitulasi Inventaris Ruang Lab</h4>
    <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: lab.ti@kampus.ac.id</p>
</div>

<table class="meta-info">
    <tr>
        <td style="width: 18%;"><b>Filter Status</b></td>
        <td style="width: 32%;">: {{ $status_aktif }}</td>
        <td style="width: 18%;"><b>Tanggal Cetak</b></td>
        <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
    </tr>
    <tr>
        <td><b>Jumlah Ruangan</b></td>
        <td>: {{ count($data_lab) }} Laboratorium</td>
        <td><b>Total Unit PC</b></td>
        <td>: {{ $total_pc }} Unit PC</td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 10%;">Kode</th>
            <th style="width: 22%;">Nama Laboratorium</th>
            <th style="width: 18%;">Penanggung Jawab</th>
            <th style="width: 10%;">Kapasitas</th>
            <th style="width: 13%;">Status</th>
            <th style="width: 22%;">Fasilitas Utama</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data_lab as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center"><b>{{ $item['kode_lab'] }}</b></td>
                <td>{{ $item['nama_lab'] }}</td>
                <td>{{ $item['penanggung_jawab'] }}</td>
                <td class="text-center">{{ $item['kapasitas_pc'] }} PC</td>
                <td class="text-center">{{ $item['status'] }}</td>
                <td>{{ $item['fasilitas'] }}</td>
            </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="4" class="text-center">TOTAL AKUMULASI KAPASITAS PERANGKAT</td>
            <td class="text-center">{{ $total_pc }} PC</td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>

<table class="ttd-table">
    <tr>
        <td>
            Mengetahui,<br>
            <b>Ketua Program Studi Teknik Informatika</b>
            <div class="ruang-ttd"></div>
            <u><b>( ........................................ )</b></u>
        </td>
        <td>
            Tangerang Selatan, {{ $tanggal_cetak }}<br>
            <b>Kepala Laboratorium Komputer</b>
            <div class="ruang-ttd"></div>
            <u><b>( ........................................ )</b></u>
        </td>
    </tr>
</table>
</body>
</html>