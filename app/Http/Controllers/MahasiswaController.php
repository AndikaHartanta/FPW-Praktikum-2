<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa.
     */
    public function index()
    {
        $data_mahasiswa = [
            ['nama' => 'Andika Hartanta', 'npm' => '2110631170067', 'prodi' => 'Informatika', 'fakultas' => 'Ilmu Komputer', 'semester' => 12],
            ['nama' => 'Diggas Fahrezah Zikry', 'npm' => '2110631170020', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 10],
            ['nama' => 'Glaudabala Al-Zahran', 'npm' => '2110631170010', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 8],
            ['nama' => 'Arnolds Sianturi', 'npm' => '2110631170050', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 9],
            ['nama' => 'Mahendras Fahri Putra', 'npm' => '2110631170072', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 9],
            ['nama' => 'Diass Rizky ', 'npm' => '2110631170136', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 8   ],
            ['nama' => 'Beladiri Tri Wahyuni', 'npm' => '2110631170086', 'prodi' => 'Pendidikan Masyarakat', 'fakultas' => 'Keguruan dan Ilmu Pendidikan', 'semester' => 9],
            
        ];

        // Di file blade, menggunakan ->nama. Ini berarti data harus berupa objek.
        // diubah array asosiatif menjadi objek standar (stdClass)
        $mahasiswa_objek = json_decode(json_encode($data_mahasiswa));

        // Kirim data objek ke view
        return view('mahasiswa', ['mahasiswa' => $mahasiswa_objek]);
    }
}
