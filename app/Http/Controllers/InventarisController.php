<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Inventaris::orderBy('nama')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:Baik,Perlu Perbaikan,Rusak'],
            'pj' => ['required', 'string', 'max:255'],
        ]);

        $inventaris = Inventaris::create($data);

        return response()->json($inventaris, 201);
    }

    public function update(Request $request, Inventaris $inventaris): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:Baik,Perlu Perbaikan,Rusak'],
            'pj' => ['required', 'string', 'max:255'],
        ]);

        $inventaris->update($data);

        return response()->json($inventaris);
    }

    public function destroy(Inventaris $inventaris): JsonResponse
    {
        $inventaris->delete();

        return response()->json(null, 204);
    }
}
