<?php

namespace App\Services\Wa;

use App\Models\WaSession;

class WaSessionManager
{
    /** Sesi percakapan hangus setelah sekian menit tanpa kabar. */
    public const TTL_MINUTES = 10;

    public function active(string $sender): ?WaSession
    {
        $session = WaSession::where('sender', $sender)->first();

        if ($session === null) {
            return null;
        }

        if ($session->last_activity_at->lt(now()->subMinutes(self::TTL_MINUTES))) {
            $session->delete();

            return null;
        }

        return $session;
    }

    public function save(string $sender, int $karyawanId, string $flow, string $step, array $payload = []): WaSession
    {
        return WaSession::updateOrCreate(
            ['sender' => $sender],
            [
                'karyawan_id' => $karyawanId,
                'flow' => $flow,
                'step' => $step,
                'payload' => $payload,
                'last_activity_at' => now(),
            ]
        );
    }

    public function clear(string $sender): void
    {
        WaSession::where('sender', $sender)->delete();
    }
}
