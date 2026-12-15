<?php

namespace App\Http\Controllers;

use App\Support\Heic;
use App\Support\Miniatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
            // np. HEIC czekający na konwersję - bez cache, żeby po konwersji od razu pojawiła się miniatura
            return redirect('/'.$zrodlo)->header('Cache-Control', 'no-store');
        }

        return response()->file($plik, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    /**
     * Przyjmuje JPG przekonwertowany w przeglądarce z pliku HEIC (public/js/heic.js).
     * Zabezpieczenia: tylko pliki z upload/, które naprawdę są HEIC i nie mają jeszcze kopii;
     * przesłany plik musi być poprawnym JPG o wymiarach zgodnych z zapisanymi w HEIC.
     * Zapisujemy go po ponownym zakodowaniu przez GD - oryginał zostaje nietknięty.
     */
    public function heic(Request $request)
    {
        $sciezka = Miniatura::sciezkaLokalna((string) $request->input('sciezka'));
        if ($sciezka === null || !str_starts_with($sciezka, 'upload/') || !is_file(public_path($sciezka))) {
            return response()->json(['ok' => false, 'blad' => 'Nieprawidłowa ścieżka'], 422);
        }
        $oryginal = public_path($sciezka);
        if (!Heic::jestHeic($oryginal)) {
            return response()->json(['ok' => false, 'blad' => 'Plik nie jest HEIC'], 422);
        }
        if (Heic::kopiaJpg($sciezka)) {
            return response()->json(['ok' => true, 'juz' => true]);
        }

        $plik = $request->file('plik');
        if (!$plik || !$plik->isValid() || $plik->getSize() > 25 * 1024 * 1024) {
            return response()->json(['ok' => false, 'blad' => 'Brak pliku'], 422);
        }
        $info = @getimagesize($plik->getRealPath());
        if (!$info || $info[2] !== IMAGETYPE_JPEG) {
            return response()->json(['ok' => false, 'blad' => 'To nie jest JPG'], 422);
        }

        $oczekiwane = Heic::wymiary($oryginal);
        [$w, $h] = $info;
        $pasuje = $oczekiwane && (
            (abs($w - $oczekiwane[0]) <= 2 && abs($h - $oczekiwane[1]) <= 2) ||
            (abs($w - $oczekiwane[1]) <= 2 && abs($h - $oczekiwane[0]) <= 2)
        );
        if (!$pasuje) {
            Log::warning('HEIC: odrzucona konwersja '.$sciezka.' - wymiary '.$w.'x'.$h.', w pliku '.json_encode($oczekiwane));
            return response()->json(['ok' => false, 'blad' => 'Wymiary nie zgadzają się z oryginałem'], 422);
        }

        @ini_set('memory_limit', '512M');
        $obraz = @imagecreatefromjpeg($plik->getRealPath());
        if (!$obraz) {
            return response()->json(['ok' => false, 'blad' => 'Nie udało się odczytać JPG'], 422);
        }
        $cel = Heic::sciezkaKopii($sciezka);
        if (!is_dir(dirname($cel))) {
            @mkdir(dirname($cel), 0775, true);
        }
        $tymczasowy = $cel.'.'.getmypid().'.tmp';
        $ok = imagejpeg($obraz, $tymczasowy, 88);
        imagedestroy($obraz);
        if (!$ok || !@rename($tymczasowy, $cel)) {
            @unlink($tymczasowy);
            return response()->json(['ok' => false, 'blad' => 'Nie udało się zapisać'], 500);
        }
        Heic::usunMiniatury($sciezka);
        Log::info('HEIC: przekonwertowano '.$sciezka.' ('.$w.'x'.$h.')');

        return response()->json(['ok' => true]);
    }
}
