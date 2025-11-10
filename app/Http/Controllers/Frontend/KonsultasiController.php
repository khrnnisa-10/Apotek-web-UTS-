<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        // Contoh tampilan yang akan dipanggil
        return view('konsultasi'); 
    }
}
