<?php

namespace App\Http\Controllers\Wa;

use App\Http\Controllers\Controller;
use App\Services\Wa\WaRouter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Titik masuk pesan dari wa-bridge (Baileys).
 * Dilindungi token bersama lewat header X-WA-TOKEN.
 */
class InboundController extends Controller
{
    public function store(Request $request, WaRouter $router): JsonResponse
    {
        $expected = (string) config('perdata.wa_bridge_token');

        abort_if(
            $expected === '' || ! hash_equals($expected, (string) $request->header('X-WA-TOKEN', '')),
            401,
            'Token bridge tidak valid.'
        );

        $data = $request->validate([
            'sender' => ['required', 'string', 'max:128'],
            'text' => ['required', 'string', 'max:1000'],
        ]);

        return response()->json([
            'reply' => $router->handle($data['sender'], $data['text']),
        ]);
    }
}
