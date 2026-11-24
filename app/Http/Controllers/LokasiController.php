<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    //
    public function index(){

        $lokasi = Lokasi::all();
        
        return view('feature.lokasi.daftar_lokasi', ['halaman' => 'lokasi', 'lokasi' => $lokasi]);

    }


    public function create(Request $request){
        $data = $request->validateWithBag('error_tambah', [
            'nama_lokasi' => 'required'
        ]);

        Lokasi::create($data);

        return redirect('/lokasi')->with('pesan', 'Data berhasil ditambahkan');

    }

    public function update(Request $request){
        $data = $request->validateWithBag('error_update', [
            'id' => 'required|numeric',
            'nama_lokasi' => 'required'
        ]);

        Lokasi::find($data['id'])->update($data);

        return redirect('/lokasi')->with('pesan', 'Data berhasil diubah');
    }

    public function delete(Request $request){
        
        $data = $request->validate([
            'id' => 'required|numeric'
        ]);

        Lokasi::delete($data['id']);

        return redirect('/lokasi')->with('pesan', 'Data telah dihapus!');
    }



}
