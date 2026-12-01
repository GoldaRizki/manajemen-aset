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

    public function create(Request $request){

        $data = $request->validateWithBag('error_tambah', [
            'nama_unit' => 'required',
            'singkatan_unit' => 'required',
            'gambar_unit' => 'required|max:5000|mimetypes:image/*'
        ]);

        if ($request->hasFile('gambar_unit')) {

            $path = $request->file('gambar_unit')->store('gambar_unit', 'public');

            $data['gambar_unit'] = $path;

            Unit::create($data);

        }

        //Unit::create($data);

        return redirect(url('/unit'))->with('pesan', 'Data berhasil ditambahkan');

        
    }
}
