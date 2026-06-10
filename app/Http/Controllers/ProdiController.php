<?php

namespace App\Http\Controllers;

use App\Models\ProdiModel;
use App\Models\FakultasModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{
    // Function untuk menampilkan halaman Prodi
    public function prodi()
    {
        try {
            // Ambil semua data prodi dengan relasi fakultas
            $prodi = DB::table('prodi')
                ->leftJoin('fakultas', 'prodi.fakultas_id', '=', 'fakultas.id')
                ->select('prodi.*', 'fakultas.fakultas_nama')
                ->get();
            
            return view('prodi', ['prodi' => $prodi]);
        } catch (\Exception $e) {
            return "Gagal mengambil data: " . $e->getMessage();
        }
    }

    // Function untuk menampilkan halaman tambah prodi
    public function prodi_tambah()
    {
        // Ambil semua data fakultas untuk dropdown
        $fakultas = DB::table('fakultas')->get();
        
        return view('prodi-tambah', compact('fakultas'));
    }

    // Function untuk memproses tambah data
    public function prodi_create(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'prodi_nama' => 'required|string|max:255',
            'fakultas_id' => 'nullable|integer|exists:fakultas,id'
        ]);

        if ($validator->fails()) {
            return redirect('/prodi/tambah')
                        ->withErrors($validator)
                        ->withInput();
        }

        // Simpan data ke database
        ProdiModel::create([
            'prodi_nama' => $request->prodi_nama,
            'fakultas_id' => $request->fakultas_id
        ]);

        return redirect('/prodi')->with('success', 'Data Program Studi berhasil ditambahkan!');
    }

    // Function untuk menampilkan halaman edit prodi
    public function prodi_ubah($id)
    {
        // Cari data prodi berdasarkan ID
        $prodi = ProdiModel::find($id);
        
        // Cek apakah data ditemukan
        if (!$prodi) {
            return redirect('/prodi')->with('error', 'Data Program Studi tidak ditemukan!');
        }
        
        // Ambil semua data fakultas untuk dropdown
        $fakultas = DB::table('fakultas')->get();
        
        return view('prodi-edit', compact('prodi', 'fakultas'));
    }

    // Function untuk memproses update data
    public function prodi_update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'prodi_nama' => 'required|string|max:255',
            'fakultas_id' => 'nullable|integer|exists:fakultas,id'
        ]);

        if ($validator->fails()) {
            return redirect('/prodi/edit/' . $id)
                        ->withErrors($validator)
                        ->withInput();
        }

        // Cari data prodi
        $prodi = ProdiModel::find($id);
        
        // Cek apakah data ditemukan
        if (!$prodi) {
            return redirect('/prodi')->with('error', 'Data Program Studi tidak ditemukan!');
        }

        // Update data
        $prodi->prodi_nama = $request->prodi_nama;
        $prodi->fakultas_id = $request->fakultas_id;
        $prodi->save();

        return redirect('/prodi')->with('success', 'Data Program Studi berhasil diupdate!');
    }

    // Function untuk menghapus data
    public function prodi_delete($id)
    {
        // Cari data prodi
        $prodi = ProdiModel::find($id);
        
        // Cek apakah data ditemukan
        if (!$prodi) {
            return redirect('/prodi')->with('error', 'Data Program Studi tidak ditemukan!');
        }
        
        // Hapus data
        $prodi->delete();

        return redirect('/prodi')->with('success', 'Data Program Studi berhasil dihapus!');
    }
}