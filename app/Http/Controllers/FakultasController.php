<?php

namespace App\Http\Controllers;

use App\Models\FakultasModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FakultasController extends Controller
{
    // Method untuk menampilkan halaman fakultas
    public function fakultas()
    {
        try {
            $fakultas = \DB::select('select * from fakultas');
            return view('fakultas', ['fakultas' => $fakultas]);
        } catch (\Exception $e) {
            return "Gagal konek database: " . $e->getMessage();
        }
    }

    // Method untuk tambah data
    public function tambahfakultas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fakultas_nama' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return redirect('/fakultas')
                        ->withErrors(['fakultas_nama' => 'Nama Fakultas wajib diisi!'])
                        ->withInput();
        }

        FakultasModel::create([
            'fakultas_nama' => $request->fakultas_nama
        ]);

        return redirect('/fakultas')->with('success', 'Data Fakultas berhasil ditambahkan!');
    }

    // Method untuk update data (SUDAH DIPERBAIKI)
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'fakultas_nama' => 'required|string|max:255'
        ]);

        // Cari data berdasarkan ID
        $fakultas = FakultasModel::find($id);
        
        //  CEK: Jika data tidak ditemukan
        if (!$fakultas) {
            return redirect('/fakultas')->with('error', 'Data Fakultas tidak ditemukan!');
        }

        // Update data
        $fakultas->fakultas_nama = $request->fakultas_nama;
        $fakultas->save();

        return redirect('/fakultas')->with('success', 'Data Fakultas berhasil diupdate!');
    }

    // Method untuk hapus data (SUDAH DIPERBAIKI)
    public function hapus($id)
    {
        // Cari data berdasarkan ID
        $fakultas = FakultasModel::find($id);
        
        // CEK: Jika data tidak ditemukan
        if (!$fakultas) {
            return redirect('/fakultas')->with('error', 'Data Fakultas tidak ditemukan!');
        }
        
        // Hapus data
        $fakultas->delete();

        return redirect('/fakultas')->with('success', 'Data Fakultas berhasil dihapus!');
    }
}