<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Services\SiswaService;
use Illuminate\Http\Request;

class SiswaController extends Controller
{

    public function __construct(protected SiswaService $siswaService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jumlahSiswa = $this->siswaService->getJumlahSiswa();
        return view('pages.admin.siswa.index', compact('jumlahSiswa'));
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
        $dataDiri = $this->siswaService->getDataDiriSiswa($siswa);
        $dataOrangTua = $this->siswaService->getDataOrangTuaSiswa($siswa);
        return view('pages.admin.siswa.show', compact('dataDiri', 'siswa', 'dataOrangTua'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        $formDataDiri = $this->siswaService->getFormEditDataDiriSiswa($siswa);
        return view('pages.admin.siswa.edit', compact(
            'siswa',
            'formDataDiri'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
