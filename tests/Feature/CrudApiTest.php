<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Inventaris;
use App\Models\Karyawan;
use App\Models\Operasional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_karyawan_crud_persists_to_database(): void
    {
        $created = $this->postJson('/karyawan', [
            'nama' => 'Ahmad Fauzi',
            'nik' => '1001',
            'jabatan' => 'Teknisi FO',
            'hp' => '081234567890',
            'status' => 'Aktif',
        ]);

        $created->assertCreated();
        $this->assertDatabaseHas('karyawan', ['nama' => 'Ahmad Fauzi', 'nik' => '1001']);
        $id = $created->json('id');

        $updated = $this->putJson("/karyawan/{$id}", [
            'nama' => 'Ahmad Fauzi',
            'nik' => '1001',
            'jabatan' => 'Teknisi Jaringan',
            'hp' => '081234567890',
            'status' => 'Cuti',
        ]);
        $updated->assertOk()->assertJsonPath('status', 'Cuti');
        $this->assertDatabaseHas('karyawan', ['id' => $id, 'status' => 'Cuti']);

        $this->getJson('/karyawan')->assertOk()->assertJsonCount(1);

        $this->deleteJson("/karyawan/{$id}")->assertNoContent();
        $this->assertDatabaseMissing('karyawan', ['id' => $id]);
    }

    public function test_absensi_stores_karyawan_id_and_validates(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Budi Santoso', 'nik' => '1002', 'jabatan' => 'Teknisi Jaringan',
            'hp' => '081234567891', 'status' => 'Aktif',
        ]);

        $created = $this->postJson('/absensi', [
            'karyawan_id' => $karyawan->id,
            'tanggal' => '2026-08-21',
            'jam' => '07:58',
            'status' => 'Hadir',
        ]);

        $created->assertCreated()
            ->assertJsonPath('nama', 'Budi Santoso')
            ->assertJsonPath('jam', '07:58');

        $absensi = Absensi::first();
        $this->assertSame($karyawan->id, $absensi->karyawan_id);
        $this->assertSame('2026-08-21', $absensi->tanggal->toDateString());
        $this->assertSame('Hadir', $absensi->status);

        $this->postJson('/absensi', [
            'karyawan_id' => 99999,
            'tanggal' => '2026-08-21',
            'jam' => '08:00',
            'status' => 'Hadir',
        ])->assertUnprocessable();

        $absensi = Absensi::first();
        $this->deleteJson("/absensi/{$absensi->id}")->assertNoContent();
        $this->assertDatabaseCount('absensi', 0);
    }

    public function test_absensi_same_karyawan_same_day_is_updated_not_duplicated(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Citra Dewi', 'nik' => '1003', 'jabatan' => 'Admin',
            'hp' => '081234567892', 'status' => 'Aktif',
        ]);

        $this->postJson('/absensi', [
            'karyawan_id' => $karyawan->id,
            'tanggal' => '2026-08-21',
            'jam' => '07:50',
            'status' => 'Hadir',
        ])->assertCreated();

        $this->postJson('/absensi', [
            'karyawan_id' => $karyawan->id,
            'tanggal' => '2026-08-21',
            'status' => 'Izin',
        ])->assertCreated();

        $this->assertDatabaseCount('absensi', 1);
        $this->assertDatabaseHas('absensi', [
            'karyawan_id' => $karyawan->id,
            'tanggal' => '2026-08-21 00:00:00',
            'status' => 'Izin',
        ]);
    }

    public function test_absensi_quick_marks_today_with_auto_time(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Dedi Kurniawan', 'nik' => '1004', 'jabatan' => 'Field Officer',
            'hp' => '081234567893', 'status' => 'Aktif',
        ]);

        $marked = $this->postJson('/absensi/quick', [
            'karyawan_id' => $karyawan->id,
            'status' => 'Hadir',
        ]);

        $marked->assertOk()
            ->assertJsonPath('karyawan_id', $karyawan->id)
            ->assertJsonPath('tanggal', now()->toDateString())
            ->assertJsonPath('status', 'Hadir');
        $this->assertNotNull($marked->json('jam'));

        $izin = $this->postJson('/absensi/quick', [
            'karyawan_id' => $karyawan->id,
            'status' => 'Izin',
        ])->assertOk();

        $this->assertSame('-', $izin->json('jam'));
    }

    public function test_operasional_crud_persists_with_teknisi_relation(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Eko Prasetyo', 'nik' => '1005', 'jabatan' => 'Teknisi FO',
            'hp' => '081234567894', 'status' => 'Aktif',
        ]);

        $created = $this->postJson('/operasional', [
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT05, Jl. Mawar No.12',
            'tanggal' => '2026-08-21',
            'status' => 'Proses',
        ]);

        $created->assertCreated()
            ->assertJsonPath('teknisi', 'Eko Prasetyo')
            ->assertJsonPath('tanggal', '2026-08-21');
        $this->assertDatabaseHas('operasional', [
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT05, Jl. Mawar No.12',
        ]);

        $operasional = Operasional::first();
        $updated = $this->putJson("/operasional/{$operasional->id}", [
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Maintenance',
            'lokasi' => 'ODP-RT05, Jl. Mawar No.12',
            'tanggal' => '2026-08-21',
            'status' => 'Selesai',
        ]);
        $updated->assertOk()->assertJsonPath('status', 'Selesai');

        $this->deleteJson("/operasional/{$operasional->id}")->assertNoContent();
        $this->assertDatabaseCount('operasional', 0);
    }

    public function test_operasional_status_can_be_changed_directly(): void
    {
        $karyawan = Karyawan::create([
            'nama' => 'Fajar Nugroho', 'nik' => '1006', 'jabatan' => 'Teknisi Jaringan',
            'hp' => '081234567895', 'status' => 'Aktif',
        ]);
        $operasional = Operasional::create([
            'karyawan_id' => $karyawan->id,
            'jenis' => 'Troubleshooting',
            'lokasi' => 'ODP-RT04',
            'tanggal' => now()->toDateString(),
            'status' => 'Belum Dikerjakan',
        ]);

        $this->patchJson("/operasional/{$operasional->id}/status", ['status' => 'Proses'])
            ->assertOk()
            ->assertJsonPath('status', 'Proses');

        $this->patchJson("/operasional/{$operasional->id}/status", ['status' => 'Tidak Valid'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('operasional', ['id' => $operasional->id, 'status' => 'Proses']);
    }

    public function test_inventaris_crud_persists_to_database(): void
    {
        $created = $this->postJson('/inventaris', [
            'nama' => 'Splicer Fujikura 60S',
            'jumlah' => 2,
            'kondisi' => 'Baik',
            'pj' => 'Ahmad Fauzi',
        ]);

        $created->assertCreated()->assertJsonPath('jumlah', 2);
        $this->assertDatabaseHas('inventaris', ['nama' => 'Splicer Fujikura 60S', 'pj' => 'Ahmad Fauzi']);

        $inventaris = Inventaris::first();
        $this->putJson("/inventaris/{$inventaris->id}", [
            'nama' => 'Splicer Fujikura 60S',
            'jumlah' => 3,
            'kondisi' => 'Perlu Perbaikan',
            'pj' => 'Ahmad Fauzi',
        ])->assertOk();

        $this->assertDatabaseHas('inventaris', ['id' => $inventaris->id, 'jumlah' => 3, 'kondisi' => 'Perlu Perbaikan']);

        $this->deleteJson("/inventaris/{$inventaris->id}")->assertNoContent();
        $this->assertDatabaseCount('inventaris', 0);
    }

    public function test_stats_endpoint_returns_real_counts(): void
    {
        $aktif = Karyawan::create([
            'nama' => 'Gita Sari', 'nik' => '1007', 'jabatan' => 'Admin',
            'hp' => '081234567896', 'status' => 'Aktif',
        ]);
        Karyawan::create([
            'nama' => 'Hendra Wijaya', 'nik' => '1008', 'jabatan' => 'Field Officer',
            'hp' => '081234567897', 'status' => 'Cuti',
        ]);

        Absensi::create(['karyawan_id' => $aktif->id, 'tanggal' => now()->toDateString(), 'jam' => '08:00', 'status' => 'Hadir']);
        Operasional::create([
            'karyawan_id' => $aktif->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT01',
            'tanggal' => now()->toDateString(),
            'status' => 'Selesai',
        ]);

        $stats = $this->getJson('/stats');

        $stats->assertOk()
            ->assertJsonPath('hariIni.totalAktif', 1)
            ->assertJsonPath('hariIni.hadir', 1)
            ->assertJsonPath('hariIni.penugasan', 1)
            ->assertJsonPath('hariIni.penugasanSelesai', 1)
            ->assertJsonPath('bulanIni.pasangBaru', 1)
            ->assertJsonPath('target.bulanan', 50)
            ->assertJsonPath('kehadiranPct.hadir', 100);

        $tren = $stats->json('trenMingguan');
        $this->assertCount(7, $tren);
        $this->assertSame(now()->toDateString(), $tren[6]['tanggal']);
        $this->assertSame(1, $tren[6]['pasang_baru']);
    }
}
