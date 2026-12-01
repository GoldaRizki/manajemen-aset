<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    //

    public function index(){
        
        $unit = Unit::all();

        return view('feature.unit.daftar_unit', ['halaman' => 'unit', 'unit' => $unit]);
    
    }
}
