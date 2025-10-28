<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;

class TamuController extends Controller
{
    // tampilkan form input
    public function form()
    {
        return view('form-tamu');
    }

    // simpan data tamu
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_tamu' => 'required',
            'nomor_kamar' => 'required',
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date',
            'status_pembayaran' => 'required',
        ]);

        Tamu::create($request->all());
        return redirect('/daftar-tamu');
    }

    // tampilkan daftar tamu
    public function daftar()
    {
        $tamu = Tamu::all();
        return view('daftar-tamu', compact('tamu'));
    }
}
