<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Halaman profil utama
     */
    public function index()
    {
        return view('profile.index', [
            'title'       => 'Profil Saya',
            'nama'        => 'Ahmad Fauzi',
            'pekerjaan'   => 'Web Developer',
            'lokasi'      => 'Jakarta, Indonesia',
            'bio'         => 'Passionate web developer dengan pengalaman 3+ tahun dalam membangun aplikasi web modern menggunakan Laravel dan ekosistem PHP.',
        ]);
    }

    /**
     * Halaman tentang saya
     */
    public function about()
    {
        return view('profile.about', [
            'title'         => 'Tentang Saya',
            'deskripsi'     => 'Saya adalah seorang developer yang passionate dalam dunia web development. Saya senang belajar teknologi baru dan berbagi pengetahuan dengan komunitas.',
            'keahlian'      => ['PHP/Laravel', 'JavaScript/Vue.js', 'MySQL', 'Git/GitHub', 'REST API Design', 'Docker'],
            'pengalaman'    => [
                ['tahun' => '2022 - Sekarang', 'posisi' => 'Senior Web Developer', 'perusahaan' => 'PT Teknologi Maju'],
                ['tahun' => '2020 - 2022', 'posisi' => 'Web Developer', 'perusahaan' => 'Startup Digital Nusantara'],
                ['tahun' => '2019 - 2020', 'posisi' => 'Junior Developer', 'perusahaan' => 'Agensi Kreatif Indonesia'],
            ],
        ]);
    }

    /**
     * Halaman portofolio
     */
    public function portfolio()
    {
        return view('profile.portfolio', [
            'title' => 'Portofolio',
            'projects' => [
                [
                    'nama'        => 'Sistem Manajemen Sekolah',
                    'deskripsi'   => 'Aplikasi lengkap untuk manajemen siswa, guru, nilai, dan jadwal pelajaran.',
                    'teknologi'   => ['Laravel 10', 'MySQL', 'Bootstrap 5', 'Livewire'],
                    'tahun'       => '2024',
                    'link'        => '#',
                ],
                [
                    'nama'        => 'E-Commerce Produk Lokal',
                    'deskripsi'   => 'Platform e-commerce untuk UMKM produk lokal dengan sistem pembayaran terintegrasi.',
                    'teknologi'   => ['Laravel 9', 'Vue.js 3', 'Midtrans API', 'Tailwind CSS'],
                    'tahun'       => '2023',
                    'link'        => '#',
                ],
                [
                    'nama'        => 'Company Profile Perusahaan',
                    'deskripsi'   => 'Website company profile dengan CMS custom untuk manajemen konten.',
                    'teknologi'   => ['Laravel 10', 'Alpine.js', 'PostgreSQL', 'Tailwind CSS'],
                    'tahun'       => '2024',
                    'link'        => '#',
                ],
            ],
        ]);
    }
}
