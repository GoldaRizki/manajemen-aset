<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsetController extends Controller
{
    //

    public function get(Request $request){
        
        return view('feature.aset.daftar_aset', ['halaman' => 'aset']);
    }

}
