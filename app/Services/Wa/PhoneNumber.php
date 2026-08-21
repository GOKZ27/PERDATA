<?php

namespace App\Services\Wa;

class PhoneNumber
{
    /**
     * Samakan format nomor: 62xxx / 8xxx / 0xxx -> 08xxxxxxxxxx.
     */
    public static function normalize(string $value): string
    {
        $digits = preg_replace('/\D/', '', $value) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }

    /**
     * JID WhatsApp ("6281234567890@s.whatsapp.net") -> 08xxxxxxxxxx.
     */
    public static function fromJid(string $jid): string
    {
        return self::normalize(strtok($jid, '@') ?: $jid);
    }
}
