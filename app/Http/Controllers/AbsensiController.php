<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Services\AbsensiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiController extends Controller
{
    public function __construct(private readonly AbsensiService $absensiService) {}

    public function index(Request $request): JsonResponse
    {
        $absensi = Absensi::with('karyawan')
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->query('tanggal')))
            ->orderByDesc('tanggal')
            ->orderByAsc('jam')
            ->get()
            ->map(fn (Absensi $a) => $a->toUi())
            ->values();

        return response()->json($absensi);
    }

    public function store(Request $request): JsonResponse
    {
        $absensi = $this->absensiService->recordHarian(...$this->validated($request));

        return response()->json($absensi->fresh('karyawan')->toUi(), 201);
    }

    /**
     * Absen cepat 1-tap: hari ini + jam otomatis.
     */
    public function quick(Request $request): JsonResponse
    {
        $absensi = $this->absensiService->recordHarian(...$this->validated($request));

        return response()->json($absensi->fresh('karyawan')->toUi());
    }

    public function update(Request $request, Absensi $absensi): JsonResponse
    {
        [$karyawanId, $status, $tanggal, $jam] = $this->validated($request);

        $request->validate([
            'tanggal' => [
                Rule::unique('absensi')
                    ->where(fn ($q) => $q->where('karyawan_id', $karyawanId))
                    ->ignore($absensi->id),
            ],
        ]);

        if ($jam === null && in_array($status, Absensi::STATUS_BERJAM, true)) {
            $jam = now()->format('H:i');
        }

        $absensi->update([
            'karyawan_id' => $karyawanId,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'jam' => $jam,
            'status' => $status,
        ]);

        return response()->json($absensi->fresh('karyawan')->toUi());
    }

    public function destroy(Absensi $absensi): JsonResponse
    {
        $absensi->delete();

        return response()->json(null, 204);
    }

    /**
     * @return array{0: int, 1: string, 2: ?string, 3: ?string} [karyawan_id, status, tanggal, jam]
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'karyawan_id' => ['required', 'integer', Rule::exists('karyawan', 'id')],
            'status' => ['required', 'in:'.implode(',', Absensi::STATUS)],
            'tanggal' => ['nullable', 'date'],
            'jam' => ['nullable', 'date_format:H:i'],
        ]);

        return [
            (int) $data['karyawan_id'],
            $data['status'],
            $data['tanggal'] ?? null,
            $data['jam'] ?? null,
        ];
    }
}
