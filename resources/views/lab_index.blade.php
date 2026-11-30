<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 960px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 3px solid #3498db; padding-bottom: 10px; }
        .nav-filter { margin-bottom: 18px; display: flex; gap: 10px; }
        .nav-btn { padding: 8px 15px; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: bold; background: #ecf0f1; color: #2c3e50; }
        .nav-btn:hover { background: #bdc3c7; }
        .nav-btn.aktif { background: #2c3e50; color: white; }
        .info-box { background: #eef6ff; border-left: 4px solid #3498db; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; display: inline-block; }
        .badge-tersedia { background-color: #27ae60; }
        .badge-maintenance { background-color: #e74c3c; }
        .btn-detail { background-color: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: bold; display: inline-block; }
        .btn-detail:hover { background-color: #2980b9; }
    </style>
</head>
<body>
<div class="container">
    <h1>{{ $judul_halaman }}</h1>

    <!-- Menu Navigasi Filter -->
    <div class="nav-filter">
        <a href="{{ url('/laboratorium') }}" class="nav-btn {{ $filter_aktif === 'Semua' ? 'aktif' : '' }}">Semua Lab</a>
        <a href="{{ url('/laboratorium/status/Tersedia') }}" class="nav-btn {{ strtolower($filter_aktif) === 'tersedia' ? 'aktif' : '' }}">Tersedia</a>
        <a href="{{ url('/laboratorium/status/Sedang Maintenance') }}" class="nav-btn {{ strtolower($filter_aktif) === 'sedang maintenance' ? 'aktif' : '' }}">Maintenance</a>
        <a href="{{ url('/laboratorium/laporan') }}" class="nav-btn" style="background: #2980b9; color: white;">Buka Halaman Laporan &amp; Export</a>
    </div>

    @if (isset($pesan_error) && $pesan_error)
        <div style="background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 12px 15px; border-radius: 5px; margin-bottom: 18px;">
            <b>Peringatan Sistem:</b> {{ $pesan_error }}
        </div>
    @endif

    <!-- Info Total Akumulasi Unit PC -->
    <div class="info-box">
        Menampilkan <b>{{ count($data_lab) }} Ruang Laboratorium</b> dengan total akumulasi <b>{{ $total_pc }} Unit PC</b>.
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data_lab as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode_lab'] }}</b></td>
                    <td>{{ $item['nama_lab'] }}</td>
                    <td>{{ $item['penanggung_jawab'] }}</td>
                    <td>{{ $item['kapasitas_pc'] }} Unit</td>
                    <td>
                        @if ($item['status'] === 'Tersedia')
                            <span class="badge badge-tersedia">Tersedia</span>
                        @else
                            <span class="badge badge-maintenance">{{ $item['status'] }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/laboratorium/detail/' . $item['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data laboratorium untuk status ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>