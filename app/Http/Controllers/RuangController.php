<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;


class RuangController extends Controller
{
    //

    public function index(){

        $ruang = Ruang::all();
        
        return view('feature.ruang.daftar_ruang', ['halaman' => 'ruang', 'ruang' => $ruang]);

    }


    public function create(Request $request){
        $data = $request->validateWithBag('error_tambah', [
            'nama_ruang' => 'required',
            'singkatan_ruang' => 'required'
        ]);

        Ruang::create($data);

        return redirect(url('/ruang'))->with('pesan', 'Data berhasil ditambahkan');

    }

    public function update(Request $request){
        $data = $request->validateWithBag('error_update', [
            'id' => 'required|numeric',
            'nama_ruang' => 'required',
            'singkatan_ruang' => 'required'
        ]);

        Ruang::find($data['id'])->update($data);

        return redirect(url('/ruang'))->with('pesan', 'Data berhasil diubah');
    }

    public function delete(Request $request){
        
        $data = $request->validate([
            'id' => 'required|numeric'
        ]);

        Ruang::destroy($data['id']);

        return redirect(url('/ruang'))->with('pesan', 'Data telah dihapus!');
    }
}
