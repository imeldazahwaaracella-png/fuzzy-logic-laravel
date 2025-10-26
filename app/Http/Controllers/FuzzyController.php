<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FuzzyController extends Controller
{
    public function index()
    {
        // Ambil semua data karyawan dari tabel
        $data = DB::table('penilaian_karyawan')
                    ->orderBy('id', 'desc')
                    ->get();

        return view('fuzzy.index', compact('data'));
    }

    public function store(Request $request)
    {
        // Simpan data baru ke database
        DB::table('penilaian_karyawan')->insert([
            'nama' => $request->nama,
            'disiplin' => $request->disiplin,
            'produktivitas' => $request->produktivitas,
            'kerjasama' => $request->kerjasama,
            'hasil_fuzzy' => null
        ]);

        return redirect('/')->with('success', 'Data karyawan berhasil ditambahkan!');
    }

    public function hitungFuzzy()
    {
        $data = DB::table('penilaian_karyawan')->get();

        foreach ($data as $row) {
            $avg = ($row->disiplin + $row->produktivitas + $row->kerjasama) / 3;

            if ($avg <= 40) {
                $kategori = "Kurang";
            } elseif ($avg <= 60) {
                $kategori = "Cukup";
            } elseif ($avg <= 80) {
                $kategori = "Baik";
            } else {
                $kategori = "Sangat Baik";
            }

            DB::table('penilaian_karyawan')
                ->where('id', $row->id)
                ->update(['hasil_fuzzy' => $kategori]);
        }

        return redirect('/')->with('success', 'Perhitungan fuzzy selesai dan hasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('penilaian_karyawan')->where('id', $id)->delete();
        return redirect('/')->with('success', 'Data berhasil dihapus!');
    }
}
