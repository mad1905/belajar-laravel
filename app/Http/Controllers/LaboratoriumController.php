<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // 1. GET /laboratorium -> Menampilkan semua lab & total PC dengan Try-Catch
    public function index()
    {
        try {
            $daftar_lab = Laboratorium::ambilSemuaLab();

            if (empty($daftar_lab)) {
                throw new \Exception("Data inventaris laboratorium masih kosong.");
            }

            $total_pc = 0;
            foreach ($daftar_lab as $lab) {
                if ($lab['kapasitas_pc'] < 0) {
                    throw new \Exception("Data kapasitas PC tidak valid (bernilai negatif) pada " . $lab['kode_lab']);
                }
                $total_pc += $lab['kapasitas_pc'];
            }

            return view('lab_index', [
                'judul_halaman' => 'Direktori dan Inventaris Laboratorium Komputer',
                'filter_aktif'  => 'Semua',
                'data_lab'      => $daftar_lab,
                'total_pc'      => $total_pc,
                'pesan_error'   => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Gagal memuat direktori laboratorium: " . $e->getMessage());

            return view('lab_index', [
                'judul_halaman' => 'Direktori dan Inventaris Laboratorium Komputer',
                'filter_aktif'  => 'Semua',
                'data_lab'      => [],
                'total_pc'      => 0,
                'pesan_error'   => $e->getMessage()
            ]);
        }
    }

    // 2. GET /laboratorium/detail/{kode} -> Menampilkan rincian 1 lab (404 jika tidak ditemukan)
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            Log::warning("Percobaan akses detail kode laboratorium tidak terdaftar: " . $kode);
            abort(404, "Laboratorium dengan kode {$kode} tidak terdaftar dalam inventaris kampus.");
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // 3. GET /laboratorium/status/{status?} -> Memfilter lab berdasarkan status dengan Try-Catch
    public function statusLab($status = 'Tersedia')
    {
        try {
            $status_valid = ['Tersedia', 'Sedang Maintenance'];

            $cocok = false;
            foreach ($status_valid as $sv) {
                if (strtolower($status) === strtolower($sv)) {
                    $cocok = true;
                    break;
                }
            }

            if (!$cocok) {
                throw new \Exception("Parameter status '{$status}' tidak dikenali. Gunakan 'Tersedia' atau 'Sedang Maintenance'.");
            }

            $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

            $total_pc = 0;
            foreach ($daftar_lab as $lab) {
                $total_pc += $lab['kapasitas_pc'];
            }

            return view('lab_index', [
                'judul_halaman' => 'Direktori Laboratorium (' . $status . ')',
                'filter_aktif'  => $status,
                'data_lab'      => $daftar_lab,
                'total_pc'      => $total_pc,
                'pesan_error'   => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Error filter status laboratorium ({$status}): " . $e->getMessage());

            return view('lab_index', [
                'judul_halaman' => 'Direktori Laboratorium',
                'filter_aktif'  => 'Error',
                'data_lab'      => [],
                'total_pc'      => 0,
                'pesan_error'   => $e->getMessage()
            ]);
        }
    }

    // 4. GET /laboratorium/laporan -> Halaman Web Laporan Inventaris Lab
    public function laporan(Request $request)
    {
        $status = $request->query('status', 'Semua');

        $daftar_lab = ($status === 'Semua')
            ? Laboratorium::ambilSemuaLab()
            : Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_laporan', [
            'data_lab'     => $daftar_lab,
            'status_aktif' => $status,
            'total_pc'     => $total_pc
        ]);
    }

    // 5. GET /laboratorium/laporan/pdf -> Export PDF Resmi Inventaris Lab
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');

        $daftar_lab = ($status === 'Semua')
            ? Laboratorium::ambilSemuaLab()
            : Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        $pdf = Pdf::loadView('lab_laporan_pdf', [
            'data_lab'      => $daftar_lab,
            'status_aktif'  => $status,
            'total_pc'      => $total_pc,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'landscape');

        $nama_file = 'Laporan-Inventaris-Lab-' . str_replace(' ', '-', $status) . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 6. GET /laboratorium/laporan/excel -> Export CSV Ramah Excel
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');

        $daftar_lab = ($status === 'Semua')
            ? Laboratorium::ambilSemuaLab()
            : Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        $nama_file = 'Laporan-Inventaris-Lab-' . str_replace(' ', '-', $status) . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($daftar_lab, $total_pc) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Lab', 'Nama Laboratorium', 'Penanggung Jawab', 'Kapasitas PC', 'Status', 'Fasilitas'], ';');

            $no = 1;
            foreach ($daftar_lab as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode_lab'],
                    $row['nama_lab'],
                    $row['penanggung_jawab'],
                    $row['kapasitas_pc'],
                    $row['status'],
                    $row['fasilitas']
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL UNIT PC KESELURUHAN', $total_pc], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}