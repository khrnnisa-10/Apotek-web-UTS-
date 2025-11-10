<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        // Return a view for the consultation page
        return view('frontend.konsultasi.index');
        
        // OR if you need to pass data:
        // $data = YourModel::all();
        // return view('frontend.konsultasi.index', compact('data'));
    }
}