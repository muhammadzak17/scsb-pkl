<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;

class BerkasController extends Controller
{
    // tampilkan semua data
    public function index()
    {
        $berkas = Berkas::all();
        return view('berkas.index', compact('berkas'));
    }

    // simpan data
    public function store(Request $request)
    {
        Berkas::create($request->all());

        return redirect()->back();
    }

    // hapus data
    public function destroy($id)
    {
        $berkas = Berkas::find($id);

        if ($berkas) {
            $berkas->delete();
        }

        return redirect()->back();
    }

    // cek berkas
    public function cek(Request $request)
    {
        $berkas = Berkas::where('nomor_berkas', $request->nomor_berkas)->first();

        return view('cek', compact('berkas'));
    }
}