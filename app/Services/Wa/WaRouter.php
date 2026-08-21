<?php

namespace App\Services\Wa;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Operasional;
use App\Models\WaLog;
use App\Models\WaSession;
use App\Services\AbsensiService;
use Illuminate\Support\Collection;

/**
 * Otak bot WhatsApp: menerima teks mentah dari bridge,
 * mengenali pengirim lewat nomor HP karyawan, lalu menjalankan
 * alur menu/absensi/penugasan dan menyusun balasan.
 */
class WaRouter
{
    private const TRIGGERS = ['/', 'menu', '@perdata', '!perdata'];

    private const MENU = "PERDATA — silakan pilih:\n".
        "1. Isi Absensi\n".
        "2. Ubah Status Tugas\n".
        "3. Lihat Tugas Hari Ini\n".
        'Ketik angka pilihan. Ketik *batal* untuk keluar.';

    private const ABSENSI_PROMPT = "Pilih status kehadiran hari ini:\n".
        "1. Hadir\n2. Tugas Lapangan\n3. Izin\n4. Sakit";

    private const STATUS_PROMPT = "Ubah menjadi status apa?\n".
        "1. Selesai\n2. Proses\n3. Belum Dikerjakan";

    public function __construct(
        private readonly WaSessionManager $sessions,
        private readonly AbsensiService $absensiService,
    ) {}

    public function handle(string $senderOrJid, string $text): string
    {
        $sender = PhoneNumber::fromJid($senderOrJid);
        $text = trim($text);

        $karyawan = Karyawan::query()
            ->get()
            ->first(fn (Karyawan $k) => PhoneNumber::normalize($k->hp) === $sender);

        $reply = $karyawan === null
            ? 'Maaf, nomor ini belum terdaftar di PERDATA. Hubungi admin untuk mendaftarkan nomor Anda.'
            : $this->route($karyawan, $sender, mb_strtolower($text));

        WaLog::create([
            'sender' => $sender,
            'karyawan_id' => $karyawan?->id,
            'inbound' => mb_substr($text, 0, 500),
            'outbound' => mb_substr($reply, 0, 1000),
        ]);

        return $reply;
    }

    private function route(Karyawan $karyawan, string $sender, string $text): string
    {
        if (in_array($text, self::TRIGGERS, true)) {
            $this->sessions->save($sender, $karyawan->id, 'menu', 'root');

            return self::MENU;
        }

        if (in_array($text, ['batal', 'cancel'], true)) {
            $this->sessions->clear($sender);

            return 'Sesi dibatalkan. Ketik / untuk membuka menu lagi.';
        }

        // Perintah cepat selalu didahulukan (bisa dipakai di tengah alur pun).
        if ($reply = $this->shortcut($karyawan, $text)) {
            $this->sessions->clear($sender);

            return $reply;
        }

        $session = $this->sessions->active($sender);

        if ($session !== null) {
            return match ($session->flow) {
                'menu' => $this->continueMenu($karyawan, $sender, $session, $text),
                'absensi' => $this->continueAbsensi($sender, $session, $text),
                'tugas' => $this->continueTugas($karyawan, $sender, $session, $text),
                default => self::MENU,
            };
        }

        return "Perintah tidak dikenali.\n\nKetik / untuk membuka menu.\n".
            'Contoh cepat: *absen hadir*, *tugas*, *selesai 1*.';
    }

    /* ---------- Perintah cepat (tanpa menu) ---------- */

    private function shortcut(Karyawan $karyawan, string $text): ?string
    {
        if (preg_match('/^absen\s+(hadir|lapangan|tugas\s+lapangan|izin|sakit)$/u', $text, $m)) {
            $status = match (trim(preg_replace('/\s+/', ' ', $m[1]) ?? '')) {
                'lapangan', 'tugas lapangan' => 'Tugas Lapangan',
                'izin' => 'Izin',
                'sakit' => 'Sakit',
                default => 'Hadir',
            };

            return $this->confirmAbsensi(
                $this->absensiService->recordHarian($karyawan->id, $status)
            )."\nKetik / untuk membuka menu.";
        }

        if ($text === 'tugas') {
            return $this->tugasList($karyawan).'Ketik / untuk membuka menu.';
        }

        if (preg_match('/^(selesai|proses|belum)\s+(\d+)$/u', $text, $m)) {
            $status = match ($m[1]) {
                'selesai' => 'Selesai',
                'proses' => 'Proses',
                default => 'Belum Dikerjakan',
            };

            $ops = $this->tugasHariIni($karyawan);

            if ($ops->isEmpty()) {
                return 'Anda tidak punya penugasan hari ini.';
            }

            $op = $ops->values()->get(((int) $m[2]) - 1);

            if ($op === null) {
                return 'Nomor penugasan tidak ditemukan. Balas *tugas* untuk melihat daftar bernomor.';
            }

            $op->update(['status' => $status]);

            return sprintf(
                'Status penugasan #%d (%s — %s) menjadi %s.',
                (int) $m[2],
                $op->jenis,
                $op->lokasi,
                $status
            );
        }

        return null;
    }

    /* ---------- Lanjutan alur per sesi ---------- */

    private function continueMenu(Karyawan $karyawan, string $sender, WaSession $session, string $text): string
    {
        return match ($text) {
            '1' => $this->goto($sender, $session, 'absensi', 'status', [], self::ABSENSI_PROMPT),
            '2' => $this->startTugasFlow($karyawan, $sender, $session),
            '3' => $this->viewTugas($karyawan, $sender),
            default => "Pilihan tidak dikenali.\n\n".self::MENU,
        };
    }

    private function continueAbsensi(string $sender, WaSession $session, string $text): string
    {
        $map = ['1' => 'Hadir', '2' => 'Tugas Lapangan', '3' => 'Izin', '4' => 'Sakit'];

        if (! isset($map[$text])) {
            return "Balasan tidak dikenali.\n\n".self::ABSENSI_PROMPT;
        }

        $absensi = $this->absensiService->recordHarian((int) $session->karyawan_id, $map[$text]);
        $this->sessions->clear($sender);

        return $this->confirmAbsensi($absensi)."\nKetik / untuk membuka menu lagi.";
    }

    private function continueTugas(Karyawan $karyawan, string $sender, WaSession $session, string $text): string
    {
        if ($session->step === 'pick') {
            $ids = $session->payload['ids'] ?? [];
            $index = ((int) $text) - 1;

            if ($text === '' || ! ctype_digit($text) || ! isset($ids[$index])) {
                return "Nomor tidak ada dalam daftar.\n\n".$this->tugasList($karyawan).'Balas nomornya saja.';
            }

            $op = Operasional::find($ids[$index]);

            if ($op === null) {
                $this->sessions->clear($sender);

                return 'Penugasan sudah tidak tersedia. Ketik / untuk memuat ulang.';
            }

            return $this->goto($sender, $session, 'tugas', 'set-status', [
                'operasional_id' => $op->id,
            ], sprintf("#%d %s — %s\n%s", $text, $op->jenis, $op->lokasi, self::STATUS_PROMPT));
        }

        // step: set-status
        $map = ['1' => 'Selesai', '2' => 'Proses', '3' => 'Belum Dikerjakan'];

        if (! isset($map[$text])) {
            return "Balasan tidak dikenali.\n\n".self::STATUS_PROMPT;
        }

        $op = Operasional::find($session->payload['operasional_id'] ?? 0);

        if ($op === null || $op->karyawan_id !== $karyawan->id) {
            $this->sessions->clear($sender);

            return 'Penugasan sudah tidak tersedia. Ketik / untuk memuat ulang.';
        }

        $op->update(['status' => $map[$text]]);
        $this->sessions->clear($sender);

        return sprintf('Status "%s — %s" menjadi %s.', $op->jenis, $op->lokasi, $map[$text]);
    }

    /* ---------- Pembantu ---------- */

    private function startTugasFlow(Karyawan $karyawan, string $sender, WaSession $session): string
    {
        $ops = $this->tugasHariIni($karyawan);

        if ($ops->isEmpty()) {
            $this->goto($sender, $session, 'menu', 'root');

            return "Anda tidak punya penugasan hari ini.\n\n".self::MENU;
        }

        $ids = $ops->pluck('id')->all();

        return $this->goto($sender, $session, 'tugas', 'pick', ['ids' => $ids],
            $this->tugasList($karyawan).'Balas nomornya untuk mengubah status.');
    }

    private function viewTugas(Karyawan $karyawan, string $sender): string
    {
        $this->sessions->clear($sender);

        return $this->tugasList($karyawan).'Ketik / untuk membuka menu lagi.';
    }

    private function tugasHariIni(Karyawan $karyawan): Collection
    {
        return Operasional::whereDate('tanggal', today())
            ->where('karyawan_id', $karyawan->id)
            ->orderBy('id')
            ->get();
    }

    private function tugasList(Karyawan $karyawan): string
    {
        $ops = $this->tugasHariIni($karyawan);

        if ($ops->isEmpty()) {
            return "Anda tidak punya penugasan hari ini.\n\n";
        }

        $lines = $ops->values()->map(
            fn (Operasional $op, int $i) => ($i + 1).'. '.$op->jenis.' — '.$op->lokasi.' ('.$op->status.')'
        );

        return "Penugasan hari ini:\n".$lines->implode("\n")."\n\n";
    }

    private function confirmAbsensi(Absensi $absensi): string
    {
        $jam = in_array($absensi->status, Absensi::STATUS_BERJAM, true) && $absensi->jam
            ? ' pukul '.substr((string) $absensi->jam, 0, 5)
            : '';

        return 'Tercatat: '.$absensi->status.$jam.'. Terima kasih!';
    }

    /**
     * Maju satu langkah sesi dan kembalikan pertanyaannya.
     */
    private function goto(string $sender, WaSession $session, string $flow, string $step, array $payload, string $prompt): string
    {
        $this->sessions->save($sender, (int) $session->karyawan_id, $flow, $step, $payload);

        return $prompt;
    }
}
