<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Karyawan::orderBy('nama')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:50'],
            'jabatan' => ['required', 'string', 'max:255'],
            'hp' => ['required', 'string', 'max:25'],
            'status' => ['required', 'in:Aktif,Cuti,Keluar'],
        ]);

        $karyawan = Karyawan::create($data);

        return response()->json($karyawan, 201);
    }

    public function update(Request $request, Karyawan $karyawan): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:50'],
            'jabatan' => ['required', 'string', 'max:255'],
            'hp' => ['required', 'string', 'max:25'],
            'status' => ['required', 'in:Aktif,Cuti,Keluar'],
        ]);

        $karyawan->update($data);

        return response()->json($karyawan);
    }

    public function destroy(Karyawan $karyawan): JsonResponse
    {
        $karyawan->delete();

        return response()->json(null, 204);
    }
}
