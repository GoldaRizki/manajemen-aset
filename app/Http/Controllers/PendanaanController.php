<?php

namespace App\Http\Controllers;

use App\Models\Pendanaan;
use Illuminate\Http\Request;

class PendanaanController extends Controller
{
    //

    public function index(){
        $pendanaan = Pendanaan::all();

        return view('feature.pendanaan.daftar_pendanaan', ['halaman' => 'pendanaan', 'pendanaan' => $pendanaan]);
    }


    public function create(Request $request){
        $data = $request->validateWithBag('error_tambah', [
            'sumber_pendanaan' => 'required',
            'singkatan_pendanaan' => 'required'
        ]);

        Pendanaan::create($data);


        return redirect(url('/pendanaan'))->with('pesan', 'Data berhasil ditambahkan');

    }


    public function update(Request $request){
        $data = $request->validateWithBag('error_update', [
            'id' => 'required|numeric',
            'sumber_pendanaan' => 'required',
            'singkatan_pendanaan' => 'required'
        ]);


        Pendanaan::find($data['id'])->update($data);

        return redirect(url('/pendanaan'))->with('pesan', 'Data berhasil diubah');
    }


    public function delete(Request $request){
        $data = $request->validate([
            'id' => 'required|numeric'
        ]);

        Pendanaan::destroy($data['id']);

        return redirect(url('/pendanaan'))->with('pesan', 'Data telah dihapus!');
    }
}
