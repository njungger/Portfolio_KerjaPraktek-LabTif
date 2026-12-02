<?php

namespace App\Http\Controllers;

use App\Models\dosen;
use App\Models\dosen_jabatan;
use App\Models\riset;
use App\Models\jabatan;
use App\Models\pengabdian;
use App\Models\buku_penulis;
use App\Models\laboratorium;
use Illuminate\Http\Request;
use App\Models\fasilitas_lab;
use App\Models\publikasi_lab;

class labcontroller extends Controller
{
    public function show(Request $request)
    {
        // Menangkap id_lab dari permintaan POST
        $id_lab = $request->input('id_lab');
        
        // Melakukan query berdasarkan id_lab yang dikirim
        $lab = laboratorium::with(['pengabdian','riset','buku_lab.buku.buku_penulis.dosen','publikasi_lab','fasilitas_lab','kegiatan_lab','mata_kuliah'])->find($id_lab);
        

        $kepalaLaboratorium = dosen::where('id_lab', $id_lab)
            ->whereHas('jabatanSaatIni.jabatan', function ($query) {
                $query->where('jabatan', 'like', '%Kepala Laboratorium%');
            })
            ->with(['jabatanSaatIni' => function ($query) {
                $query->where('sampai_tahun', '>=', 2024); // Jabatan aktif
            }])
            ->first();

        if ($lab) {
            return view('lab', compact('lab','kepalaLaboratorium'));
        } else {
            return redirect()->back()->with('error', 'Laboratorium tidak ditemukan');
        }
    }
}
