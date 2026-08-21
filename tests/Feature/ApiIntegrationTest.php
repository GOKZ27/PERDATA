<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\Operasional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_validation_errors_are_returned_in_indonesian(): void
    {
        $response = $this->postJson('/karyawan', []);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.nama.0', 'nama wajib diisi.')
            ->assertJsonPath('errors.nik.0', 'NIK wajib diisi.');
    }

    public function test_stats_weekly_labels_use_indonesian_day_names(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Ahmad Fauzi', 'nik' => '1001', 'jabatan' => 'Teknisi FO',
            'hp' => '081234567890', 'status' => 'Aktif',
        ]);

        Operasional::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT01',
            'tanggal' => now()->toDateString(),
            'status' => 'Selesai',
        ]);

        $labels = $this->getJson('/stats')
            ->assertOk()
            ->json('trenMingguan.*.label');

        $this->assertCount(7, $labels);

        foreach ($labels as $label) {
            $this->assertContains($label, ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']);
        }
    }

    public function test_deleting_karyawan_keeps_operasional_without_relation(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Budi Santoso', 'nik' => '1002', 'jabatan' => 'Teknisi Jaringan',
            'hp' => '081234567891', 'status' => 'Aktif',
        ]);

        $operasional = Operasional::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Troubleshooting',
            'lokasi' => 'ODP-RT03',
            'tanggal' => now()->toDateString(),
            'status' => 'Proses',
        ]);

        $this->deleteJson("/karyawan/{$karyawan->id}")
            ->assertNoContent();

        $this->assertDatabaseHas('operasional', ['id' => $operasional->id, 'karyawan_id' => null]);
    }

    public function test_stats_counts_seeded_history_for_weekly_trend(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Citra Dewi', 'nik' => '1003', 'jabatan' => 'Admin',
            'hp' => '081234567892', 'status' => 'Aktif',
        ]);

        Operasional::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT05',
            'tanggal' => now()->subDays(2)->toDateString(),
            'status' => 'Selesai',
        ]);

        $tren = $this->getJson('/stats')
            ->assertOk()
            ->json('trenMingguan');

        $duaHariLalu = collect($tren)->firstWhere('tanggal', now()->subDays(2)->toDateString());

        $this->assertNotNull($duaHariLalu);
        $this->assertSame(1, $duaHariLalu['pasang_baru']);
    }
}
