<?php

namespace App\Models;

class Laboratorium
{
    private static $data_lab = [
        [
            'kode_lab'         => 'LAB-01',
            'nama_lab'         => 'Lab Pemrograman Dasar & Algoritma',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 Unit PC Core i5, Proyektor Epson, AC Sentral, Whiteboard, XAMPP & VS Code'
        ],
        [
            'kode_lab'         => 'LAB-02',
            'nama_lab'         => 'Lab Jaringan Komputer & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => '35 Unit PC Linux/Windows, Router Mikrotik, Cisco Switch, Crimping Tools, Kabel UTP'
        ],
        [
            'kode_lab'         => 'LAB-03',
            'nama_lab'         => 'Lab Kecerdasan Buatan & Visi Komputer',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 30,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '30 Unit PC GPU RTX Series, Anaconda Python, Kamera HD, Smart TV 65 Inch'
        ],
        [
            'kode_lab'         => 'LAB-04',
            'nama_lab'         => 'Lab Rekayasa Perangkat Lunak & Web',
            'penanggung_jawab' => 'Andi Kurniawan, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 Unit PC RAM 16GB, Laragon, Composer, Git, Docker, High-Speed Wi-Fi'
        ],
        [
            'kode_lab'         => 'LAB-05',
            'nama_lab'         => 'Lab Multimedia, Game & Teknologi Imersif',
            'penanggung_jawab' => 'Dina Marlina, S.Kom., M.Ds.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '25 Unit PC Workstation, Headset VR Meta Quest, Pen Tablet Wacom, Unity & Blender'
        ],
    ];

    // 1. Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    // 2. Mengembalikan satu data lab spesifik berdasarkan kode_lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // 3. Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$data_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}