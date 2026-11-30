<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Laboratorium Komputer</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1020px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #2980b9; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        .btn-back { background: #7f8c8d; margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 12px; font-weight: bold; }
        .bg-tersedia { background: #27ae60; }
        .bg-maintenance { background: #c0392b; }
        .summary-box { margin-top: 20px; padding: 15px; background: #eef6ff; border-left: 5px solid #2980b9; border-radius: 5px; line-height: 1.8; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Rekapitulasi Inventaris Laboratorium (Status: {{ $status_aktif }})</h2>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/laboratorium/laporan') }}">
            <label><b>Filter Status Lab:</b></label>
            <select name="status">
                <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Laboratorium</option>
                <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Sedang Maintenance" {{ $status_aktif == 'Sedang Maintenance' ? 'selected' : '' }}>Sedang Maintenance</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div>
            <a href="{{ url('/laboratorium/laporan/pdf?status=' . urlencode($status_aktif) . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/laboratorium/laporan/pdf?status=' . urlencode($status_aktif) . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/laboratorium/laporan/excel?status=' . urlencode($status_aktif)) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Lab</th>
                <th>Nama Laboratorium</th>
                <th>Penanggung Jawab</th>
                <th>Kapasitas PC</th>
                <th>Status</th>
                <th>Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_lab as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode_lab'] }}</b></td>
                    <td>{{ $item['nama_lab'] }}</td>
                    <td>{{ $item['penanggung_jawab'] }}</td>
                    <td>{{ $item['kapasitas_pc'] }} Unit</td>
                    <td>
                        @if ($item['status'] === 'Tersedia')
                            <span class="badge bg-tersedia">Tersedia</span>
                        @else
                            <span class="badge bg-maintenance">{{ $item['status'] }}</span>
                        @endif
                    </td>
                    <td>{{ $item['fasilitas'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <b>Total Ruang Laboratorium:</b> {{ count($data_lab) }} Ruangan <br>
        <b>Total Akumulasi Perangkat Komputer:</b> <span style="font-size: 16px; color: #2980b9;"><b>{{ $total_pc }} Unit PC</b></span>
    </div>

    <a href="{{ url('/laboratorium') }}" class="btn btn-back no-print">&laquo; Kembali ke Direktori Lab</a>
</div>
</body>
</html>