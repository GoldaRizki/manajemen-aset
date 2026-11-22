<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsetController extends Controller
{
    //

    public function get(Request $request){
        
        return view('aset.daftar_aset', ['halaman' => 'aset']);
    }

}
