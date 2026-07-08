<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $totalMahasiswa = Mahasiswa::count();
        $latestMahasiswa = Mahasiswa::latest()->take(5)->get();
        return view('dashboard', compact('totalMahasiswa', 'latestMahasiswa'));
    }

    public function formMahasiswa()
    {
        return view('mahasiswa');
    }

    public function storeMahasiswa(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:3|max:255',
            'nim' => 'required|numeric|unique:mahasiswa,nim',
            'email' => 'required|email|max:255',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.form')->with('success', 'Data berhasil disimpan');
    }

    public function apiMahasiswa()
    {
        $mahasiswa = Mahasiswa::all();
        return response()->json([
            'message' => 'Data mahasiswa',
            'data' => $mahasiswa
        ], 200);
    }

    public function securityChecklist()
    {
        return view('security');
    }
}
