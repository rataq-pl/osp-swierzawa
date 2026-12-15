<?php

namespace App\Support;

/**
 * Zdjęcia HEIC z iPhone'a, wgrane jako ".jpg" (lub bez rozszerzenia).
 *
 * Serwer nie ma dekodera HEIC, więc konwersję robi przeglądarka odwiedzającego (public/js/heic.js)
 * i odsyła gotowy JPG. Zapisujemy go obok - w storage/app/heic/{ścieżka}.jpg - a oryginał w public/upload
 * zostaje nietknięty (pliki są w repozytorium, nadpisanie psułoby git pull przy wdrożeniu).
 * Miniatura::generuj używa tej kopii zamiast oryginału.
 */
class Heic
{
    private const MARKI = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'mif1', 'msf1'];

    public static function jestHeic(string $plik): bool
    {
        $naglowek = @file_get_contents($plik, false, null, 0, 12);

        return is_string($naglowek) && strlen($naglowek) === 12
            && substr($naglowek, 4, 4) === 'ftyp'
            && in_array(substr($naglowek, 8, 4), self::MARKI, true);
    }

    public static function sciezkaKopii(string $sciezka): string
    {
        return storage_path('app/heic/'.$sciezka.'.jpg');
    }

    public static function kopiaJpg(string $sciezka): ?string
    {
        $kopia = self::sciezkaKopii($sciezka);

        return is_file($kopia) ? $kopia : null;
    }

    /**
     * Wymiary obrazu zapisane w HEIC (pudełka "ispe"). Zwraca największe znalezione [szer, wys] albo null.
     * Plik bywa podzielony na kafle 512x512 - każdy ma własne ispe, dlatego bierzemy największe.
     */
    public static function wymiary(string $plik): ?array
    {
        // pudełko "meta" bywa na początku albo - po danych obrazu - na samym końcu pliku
        $limit = 2 * 1024 * 1024;
        $rozmiar = @filesize($plik);
        if (!$rozmiar) {
            return null;
        }
        $dane = (string) @file_get_contents($plik, false, null, 0, $limit);
        if ($rozmiar > $limit) {
            $dane .= (string) @file_get_contents($plik, false, null, max($limit, $rozmiar - $limit));
        }
        $najwieksze = null;
        $poz = 0;
        while (($poz = strpos($dane, 'ispe', $poz)) !== false) {
            if ($poz + 16 <= strlen($dane)) {
                ['w' => $w, 'h' => $h] = unpack('Nw/Nh', substr($dane, $poz + 8, 8));
                if ($w > 0 && $h > 0 && $w < 20000 && $h < 20000 && (!$najwieksze || $w * $h > $najwieksze[0] * $najwieksze[1])) {
                    $najwieksze = [$w, $h];
                }
            }
            $poz += 4;
        }

        return $najwieksze;
    }

    /** Usuwa wygenerowane wcześniej miniatury pliku (żeby powstały na nowo z kopii JPG). */
    public static function usunMiniatury(string $sciezka): void
    {
        foreach (Miniatura::SZEROKOSCI as $szerokosc) {
            @unlink(public_path(Miniatura::KATALOG.'/'.$szerokosc.'/'.$sciezka.'.webp'));
        }
    }
}
