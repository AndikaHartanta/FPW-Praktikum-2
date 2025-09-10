<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku.
     */
    public function index()
    {
        // Untuk sementara, kita ganti Buku::all() dengan data statis di bawah ini
        // agar bisa langsung tampil tanpa database.
        $data_buku = [
            ['judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'kategori' => 'Fiksi, Roman'],
            ['judul' => 'Atomic Habits', 'pengarang' => 'James Clear', 'penerbit' => 'Penguin Random House', 'tahun_terbit' => 2018, 'kategori' => 'Pengembangan Diri'],
            ['judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 'pengarang' => 'Yuval Noah Harari', 'penerbit' => 'KPG', 'tahun_terbit' => 2011, 'kategori' => 'Non-Fiksi, Sejarah'],
            ['judul' => 'Bumi Manusia', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun_terbit' => 1980, 'kategori' => 'Fiksi, Sejarah'],
            ['judul' => 'Dune', 'pengarang' => 'Frank Herbert', 'penerbit' => 'Chilton Books', 'tahun_terbit' => 1965, 'kategori' => 'Fiksi, Sains Fiksi'],
            ['judul' => 'Filosofi Teras', 'pengarang' => 'Henry Manampiring', 'penerbit' => 'Kompas', 'tahun_terbit' => 2018, 'kategori' => 'Filsafat, Stoikisme'],
            ['judul' => 'The Lord of the Rings', 'pengarang' => 'J.R.R. Tolkien', 'penerbit' => 'Allen & Unwin', 'tahun_terbit' => 1954, 'kategori' => 'Fiksi, Fantasi'],
            ['judul' => 'Clean Code: A Handbook of Agile Software Craftsmanship', 'pengarang' => 'Robert C. Martin', 'penerbit' => 'Prentice Hall', 'tahun_terbit' => 2008, 'kategori' => 'Teknologi, Pemrograman'],
            ['judul' => 'Cantik Itu Luka', 'pengarang' => 'Eka Kurniawan', 'penerbit' => 'Gramedia Pustaka Utama', 'tahun_terbit' => 2002, 'kategori' => 'Fiksi, Sastra'],
        ];

        // Ubah array menjadi objek agar bisa dipanggil dengan ->judul di blade
        $buku_objek = json_decode(json_encode($data_buku));

        // Kirim data buku ke view 'buku'
        return view('buku', ['buku' => $buku_objek]);
    }
}