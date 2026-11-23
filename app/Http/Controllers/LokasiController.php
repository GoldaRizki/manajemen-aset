<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LokasiController extends Controller
{
    //
    public function get(){

        
        
        return view('feature.lokasi.daftar_lokasi', ['halaman' => 'lokasi']);

    }

}
