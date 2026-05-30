<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    /**
     * Menampilkan halaman sapaan dengan data dinamis
     * Hands-on: MVC Sederhana
     */
    public function index()
    {
        return view('sapaan', [
            'nama'   => 'Dibimbing Coding',
            'materi' => 'Laravel Framework',
        ]);
    }
}
