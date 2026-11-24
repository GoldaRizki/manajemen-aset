<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsetController extends Controller
{
    //

    public function index(Request $request){
        
        return view('feature.aset.daftar_aset', ['halaman' => 'aset']);
    }

}
