<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Operasional;
use App\Models\WaSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WaInboundTest extends TestCase
{
    use RefreshDatabase;

    private const SENDER = '6281234567890@s.whatsapp.net';

    private const TOKEN = 'testing-bridge-token';

    private Karyawan $karyawan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->karyawan = Karyawan::create([
            'nama' => 'Ahmad Fauzi',
            'nik' => '1001',
            'jabatan' => 'Teknisi FO',
            'hp' => '081234567890',
            'status' => 'Aktif',
        ]);
    }

    private function wa(string $text, ?string $sender = null, string $token = self::TOKEN)
    {
        return $this->postJson('/api/wa/inbound', [
            'sender' => $sender ?? self::SENDER,
            'text' => $text,
        ], ['X-WA-TOKEN' => $token]);
    }

    public function test_rejects_invalid_bridge_token(): void
    {
        $this->wa('/', token: 'token-salah')->assertUnauthorized();
    }

    public function test_unregistered_number_gets_hint_and_nothing_recorded(): void
    {
        $response = $this->wa('absen hadir', sender: '628999888777@s.whatsapp.net');

        $this->assertStringContainsString('belum terdaftar', $response->assertOk()->json('reply'));
        $this->assertSame(0, Absensi::count());
    }

    public function test_menu_trigger_shows_options_and_opens_session(): void
    {
        $reply = $this->wa('/')->assertOk()->json('reply');

        $this->assertStringContainsString('Isi Absensi', $reply);
        $this->assertStringContainsString('Ubah Status Tugas', $reply);
        $this->assertDatabaseHas('wa_sessions', ['sender' => '081234567890', 'flow' => 'menu', 'step' => 'root']);
    }

    public function test_absensi_flow_through_menu_records_attendance(): void
    {
        $this->wa('/');
        $prompt = $this->wa('1')->json('reply');

        $this->assertStringContainsString('Tugas Lapangan', $prompt);

        $reply = $this->wa('3')->json('reply');

        $this->assertStringContainsString('Tercatat: Izin', $reply);
        $this->assertDatabaseHas('absensi', [
            'karyawan_id' => $this->karyawan->id,
            'status' => 'Izin',
            'tanggal' => today()->toDateString().' 00:00:00',
        ]);
        $this->assertNull(WaSession::where('sender', '081234567890')->first());
    }

    public function test_shortcut_absen_hadir_sets_auto_time(): void
    {
        Carbon::setTestNow(today()->setTime(8, 15));

        $reply = $this->wa('absen hadir')->assertOk()->json('reply');

        $this->assertStringContainsString('Tercatat: Hadir pukul 08:15', $reply);
        $this->assertDatabaseHas('absensi', [
            'karyawan_id' => $this->karyawan->id,
            'status' => 'Hadir',
            'jam' => '08:15',
        ]);
    }

    public function test_tugas_flow_updates_status_by_number(): void
    {
        $op = Operasional::create([
            'karyawan_id' => $this->karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT01',
            'tanggal' => today()->toDateString(),
            'status' => 'Belum Dikerjakan',
        ]);

        $this->wa('/');
        $this->assertStringContainsString('ODP-RT01', $this->wa('2')->json('reply'));
        $this->assertStringContainsString('Selesai', $this->wa('1')->json('reply'));

        $reply = $this->wa('1')->json('reply');

        $this->assertStringContainsString('menjadi Selesai', $reply);
        $this->assertDatabaseHas('operasional', ['id' => $op->id, 'status' => 'Selesai']);
        $this->assertNull(WaSession::where('sender', '081234567890')->first());
    }

    public function test_direct_selesai_number_skips_menu(): void
    {
        $pertama = Operasional::create([
            'karyawan_id' => $this->karyawan->id,
            'jenis' => 'Pasang Baru',
            'lokasi' => 'ODP-RT01',
            'tanggal' => today()->toDateString(),
            'status' => 'Proses',
        ]);
        $kedua = Operasional::create([
            'karyawan_id' => $this->karyawan->id,
            'jenis' => 'Troubleshooting',
            'lokasi' => 'ODP-RT02',
            'tanggal' => today()->toDateString(),
            'status' => 'Belum Dikerjakan',
        ]);

        $reply = $this->wa('selesai 2')->json('reply');

        $this->assertStringContainsString('#2', $reply);
        $this->assertDatabaseHas('operasional', ['id' => $kedua->id, 'status' => 'Selesai']);
        $this->assertDatabaseHas('operasional', ['id' => $pertama->id, 'status' => 'Proses']);
    }

    public function test_batal_clears_session(): void
    {
        $this->wa('/');

        $reply = $this->wa('batal')->json('reply');

        $this->assertStringContainsString('dibatalkan', $reply);
        $this->assertNull(WaSession::where('sender', '081234567890')->first());
    }

    public function test_expired_session_is_not_continued(): void
    {
        WaSession::create([
            'sender' => '081234567890',
            'karyawan_id' => $this->karyawan->id,
            'flow' => 'menu',
            'step' => 'root',
            'last_activity_at' => now()->subMinutes(11),
        ]);

        $reply = $this->wa('1')->json('reply');

        $this->assertStringNotContainsString('kehadiran', $reply);
        $this->assertStringContainsString('tidak dikenali', $reply);
    }
}
