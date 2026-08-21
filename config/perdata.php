<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Target Operasional
    |--------------------------------------------------------------------------
    |
    | Target bulanan yang dipakai untuk menghitung progres di dashboard.
    |
    */

    'target_pasang_baru_bulanan' => env('PERDATA_TARGET_PASANG_BARU', 50),

    /*
    |--------------------------------------------------------------------------
    | Bridge WhatsApp
    |--------------------------------------------------------------------------
    |
    | Token bersama antara Laravel dan folder wa-bridge/ (Baileys).
    | Setiap request ke /api/wa/inbound wajib mengirim header
    | X-WA-TOKEN dengan nilai yang sama.
    |
    */

    'wa_bridge_token' => env('WA_BRIDGE_TOKEN'),

];
