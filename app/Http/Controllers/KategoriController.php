<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    //

    public function index(){
        
        $kategori =  Kategori::all();


        return view('feature.kategori.daftar_kategori', ['halaman' => 'kategori', 'kategori' => $kategori]);
    }


    public function create(Request $request){
        $data = $request->validateWithBag('error_tambah', [
            'nama_kategori' => 'required',
            'singkatan_kategori' => 'required'
        ]);

        Kategori::create($data);


        return redirect(url('/kategori'))->with('pesan', 'Data berhasil ditambahkan');

    }

    public function update(Request $request){
        $data = $request->validateWithBag('error_update', [
            'id' => 'required|numeric',
            'nama_kategori' => 'required',
            'singkatan_kategori' => 'required'
        ]);


        Kategori::find($data['id'])->update($data);

        return redirect(url('/kategori'))->with('pesan', 'Data berhasil diubah');
    }


    public function delete(Request $request){
        $data = $request->validate([
            'id' => 'required|numeric'
        ]);

        Kategori::destroy($data['id']);

        return redirect(url('/kategori'))->with('pesan', 'Data telah dihapus!');
    }
}
