<?php

namespace App\Support;

/**
 * Zmniejszone kopie zdjęć w WebP: /miniatury/{szerokosc}/{sciezka}.webp
 *
 * Plik powstaje przy pierwszym żądaniu (MiniaturyController) i leży w public/miniatury,
 * więc kolejne żądania serwer WWW obsługuje statycznie, bez PHP.
 */
class Miniatura
{
    public const SZEROKOSCI = [400, 700, 1200, 1920];
    public const KATALOG = 'miniatury';
    // '' - stare uploady bez rozszerzenia (często HEIC z iPhone'a)
    private const ROZSZERZENIA = ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif', ''];

    public static function url(?string $zrodlo, int $szerokosc): string
    {
        $sciezka = self::sciezkaLokalna($zrodlo);
        if ($sciezka === null || !in_array($szerokosc, self::SZEROKOSCI, true)) {
            return (string) $zrodlo;
        }

        return '/'.self::KATALOG.'/'.$szerokosc.'/'.self::kodujSciezke($sciezka).'.webp';
    }

    /** Ścieżka względem public/ lub null, gdy to nie lokalne zdjęcie. */
    public static function sciezkaLokalna(?string $zrodlo): ?string
    {
        if (!$zrodlo) {
            return null;
        }
        $zrodlo = preg_replace('#^https?://(www\.)?osp-swierzawa\.pl#i', '', trim($zrodlo));
        $zrodlo = rawurldecode(strtok($zrodlo, '?#'));
        if (!str_starts_with($zrodlo, '/') || str_contains($zrodlo, '..')) {
            return null;
        }
        $sciezka = ltrim($zrodlo, '/');
        if (!str_starts_with($sciezka, 'upload/') && !str_starts_with($sciezka, 'assets/')) {
            return null;
        }
        if (!in_array(strtolower(pathinfo($sciezka, PATHINFO_EXTENSION)), self::ROZSZERZENIA, true)) {
            return null;
        }

        return $sciezka;
    }

    /** Kadr z filmu (public/upload/video/plakaty/{nazwa}.jpg) albo null, gdy go nie ma. */
    public static function plakatWideo(?string $urlWideo): ?string
    {
        if (!$urlWideo) {
            return null;
        }
        $plakat = '/upload/video/plakaty/'.pathinfo(strtok($urlWideo, '?#'), PATHINFO_FILENAME).'.jpg';

        return is_file(public_path($plakat)) ? $plakat : null;
    }

    /** Podmienia src obrazków w treści HTML wpisu na miniatury. */
    public static function wTresci(string $html, int $szerokosc = 1200): string
    {
        return preg_replace_callback('/(<img\b[^>]*?\bsrc=)(["\'])([^"\']+)\2/i', function ($m) use ($szerokosc) {
            return $m[1].$m[2].self::url($m[3], $szerokosc).$m[2];
        }, $html);
    }

    /**
     * Tworzy plik miniatury. Zwraca jego pełną ścieżkę albo null, gdy się nie da
     * (brak źródła, nieobsługiwany format, za mało pamięci).
     */
    public static function generuj(string $sciezka, int $szerokosc): ?string
    {
        $zrodlo = public_path($sciezka);
        if (!is_file($zrodlo)) {
            return null;
        }
        $cel = public_path(self::KATALOG.'/'.$szerokosc.'/'.$sciezka.'.webp');
        if (is_file($cel)) {
            return $cel;
        }

        @ini_set('memory_limit', '512M');
        // Format po zawartości, nie po rozszerzeniu - iPhone zapisuje HEIC także jako ".jpg"
        if (Heic::jestHeic($zrodlo)) {
            $zrodlo = Heic::kopiaJpg($sciezka);
            if ($zrodlo === null) {
                return null; // przeglądarka odwiedzającego przekonwertuje plik (public/js/heic.js)
            }
        }
        $obraz = @imagecreatefromstring((string) file_get_contents($zrodlo));
        if (!$obraz) {
            return null;
        }
        $obraz = self::obrocWgExif($obraz, $zrodlo);

        $w = imagesx($obraz);
        $h = imagesy($obraz);
        if ($w > $szerokosc) {
            $nowa = imagecreatetruecolor($szerokosc, (int) round($h * $szerokosc / $w));
            imagealphablending($nowa, false);
            imagesavealpha($nowa, true);
            imagecopyresampled($nowa, $obraz, 0, 0, 0, 0, imagesx($nowa), imagesy($nowa), $w, $h);
            imagedestroy($obraz);
            $obraz = $nowa;
        } elseif (!imageistruecolor($obraz)) {
            imagepalettetotruecolor($obraz);
        }

        if (!is_dir(dirname($cel))) {
            @mkdir(dirname($cel), 0775, true);
        }
        $tymczasowy = $cel.'.'.getmypid().'.tmp';
        $ok = imagewebp($obraz, $tymczasowy, 78);
        imagedestroy($obraz);
        if (!$ok || !@rename($tymczasowy, $cel)) {
            @unlink($tymczasowy);
            return null;
        }

        return $cel;
    }

    private static function kodujSciezke(string $sciezka): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $sciezka)));
    }

    private static function obrocWgExif($obraz, string $plik)
    {
        if (!function_exists('exif_read_data')) {
            return $obraz;
        }
        if (@exif_imagetype($plik) !== IMAGETYPE_JPEG) {
            return $obraz;
        }
        $exif = @exif_read_data($plik);
        $kat = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };
        if ($kat === 0) {
            return $obraz;
        }
        $obrocony = imagerotate($obraz, $kat, 0);
        if ($obrocony) {
            imagedestroy($obraz);
            return $obrocony;
        }

        return $obraz;
    }
}
