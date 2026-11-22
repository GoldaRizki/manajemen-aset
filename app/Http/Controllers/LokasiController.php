<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LokasiController extends Controller
{
    //
    public function get(){
        
        return view('layout.masters.halaman_master', ['halaman' => 'lokasi']);

    }

}
