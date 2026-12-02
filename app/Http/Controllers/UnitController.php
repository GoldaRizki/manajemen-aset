<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        
        return redirect(url('/unit'))->with('pesan', 'Data berhasil ditambahkan');

    }

    public function update(Request $request){
        $data = $request->validateWithBag('error_update', [
            'id' => 'required|numeric',
            'nama_unit' => 'required',
            'singkatan_unit' => 'required',
            'gambar_unit' => 'max:5000|mimetypes:image/*'
        ]);

        $unit = Unit::find($data['id']);

        if($request->hasFile('gambar_unit')){
            //hapus file lama dari directory
            if(Storage::disk('public')->exists($unit->gambar_unit)){
                Storage::disk('public')->delete($unit->gambar_unit);
            }

            //masukkan file baru

            $path = $request->file('gambar_unit')->store('gambar_unit', 'public');

            $data["gambar_unit"] = $path;
        }

        $unit->update($data);


        return redirect(url('/unit'))->with('pesan', 'Data berhasil diubah');
    }


    public function delete(Request $request){
        
        $data = $request->validate([
            'id' => 'required|numeric'
        ]);

        $unit = Unit::find($data['id']);

        if(Storage::disk('public')->exists($unit->gambar_unit)){

            Storage::disk('public')->delete($unit->gambar_unit);

        }

        $unit->delete();

        return redirect(url('/unit'))->with('pesan', 'Data telah dihapus!');

    }
}
