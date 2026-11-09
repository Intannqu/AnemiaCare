<?php

namespace App\Http\Controllers;

use App\Models\InformasiAnemia;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Beranda: konten edukasi diambil dari informasi yang dikelola admin (hanya yang aktif).
     */
    public function __invoke(): View
    {
        return view('home', [
            'informasi' => InformasiAnemia::terurut(hanyaAktif: true)->groupBy('kategori'),
        ]);
    }
}
