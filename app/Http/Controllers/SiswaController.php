<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function dataSiswa()
    {
        $title = "Data Siswa";
        $siswas = Siswa::paginate(10);
        // dd($siswas);
        $jumlah = Siswa::count();
        $aktif = Siswa::where('status', 'aktif')->count();
        $tidakAktif = Siswa::where('status', 'tidak aktif')->count();
        $jumlahKelas = Siswa::pluck('kelas')->unique()->count();
        return view('dataSiswa', compact('title', 'siswas', 'jumlah', 'aktif', 'tidakAktif', 'jumlahKelas'));
    }

    public function dashboard()
    {
        $title = "Dashboard";
        return view('dashboard', compact('title'));
    }

    public function dataKelas()
    {
        $title = "Data Kelas";
        return view('kelas', compact('title'));
    }

    public function dataNilai()
    {
        $title = "Data Nilai";
        return view('nilai', compact('title'));
    }

    public function dataLaporan()
    {
        $title = "Data Laporan";
        return view('laporan', compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        //
    }
}
