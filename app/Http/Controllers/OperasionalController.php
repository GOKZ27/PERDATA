<?php

namespace App\Http\Controllers;

use App\Models\Operasional;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OperasionalController extends Controller
{
    public function index(): JsonResponse
    {
        $operasional = Operasional::with('karyawan')
            ->orderByDesc('tanggal')
            ->orderByAsc('id')
            ->get()
            ->map(fn (Operasional $o) => $o->toUi())
            ->values();

        return response()->json($operasional);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        $operasional = Operasional::create([
            'karyawan_id' => $data['karyawan_id'],
            'jenis' => $data['jenis'],
            'lokasi' => $data['lokasi'],
            'tanggal' => $data['tanggal'],
            'status' => $data['status'],
        ]);

        return response()->json($operasional->toUi(), 201);
    }

    public function update(Request $request, Operasional $operasional): JsonResponse
    {
        $data = $this->validated($request);

        $operasional->update([
            'karyawan_id' => $data['karyawan_id'],
            'jenis' => $data['jenis'],
            'lokasi' => $data['lokasi'],
            'tanggal' => $data['tanggal'],
            'status' => $data['status'],
        ]);

        return response()->json($operasional->fresh('karyawan')->toUi());
    }

    /**
     * Ubah status saja (1 klik pada chip status).
     */
    public function updateStatus(Request $request, Operasional $operasional): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Operasional::STATUS)],
        ]);

        $operasional->update(['status' => $data['status']]);

        return response()->json($operasional->fresh('karyawan')->toUi());
    }

    public function destroy(Operasional $operasional): JsonResponse
    {
        $operasional->delete();

        return response()->json(null, 204);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'karyawan_id' => ['required', 'integer', Rule::exists('karyawan', 'id')],
            'jenis' => ['required', 'in:'.implode(',', Operasional::JENIS)],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:'.implode(',', Operasional::STATUS)],
        ]);
    }
}
