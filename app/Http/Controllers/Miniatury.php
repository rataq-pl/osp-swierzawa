<?php

namespace App\Http\Controllers;

use App\Support\Miniatura;

class Miniatury extends Controller
{
    /** Pierwsze żądanie o miniaturę - tworzy plik; kolejne obsługuje już serwer WWW statycznie. */
    public function pokaz(int $szerokosc, string $sciezka)
    {
        $zrodlo = Miniatura::sciezkaLokalna('/'.preg_replace('/\.webp$/', '', $sciezka));
        abort_if($zrodlo === null || !in_array($szerokosc, Miniatura::SZEROKOSCI, true), 404);

        $plik = Miniatura::generuj($zrodlo, $szerokosc);
        if ($plik === null) {
            abort_unless(is_file(public_path($zrodlo)), 404);
            return redirect('/'.$zrodlo);
        }

        return response()->file($plik, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
