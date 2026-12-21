<?php

namespace App\Support;

/**
 * Wirtualne muzeum na /historia. Każdy zeskanowany dokument (księga protokołów, kronika...) to jeden
 * plik resources/muzeum/<zbior>.json, a jego skany leżą w public/muzeum/<zbior>/ (strona-01.webp + miniatury/).
 * Nowy PDF: php artisan muzeum:importuj plik.pdf <zbior> - tnie skany i zakłada szkielet JSON,
 * w którym zostaje dopisać protokoły (data, tytuł, transkrypcja, numery stron).
 */
class Muzeum
{
    public static function katalog(): string
    {
        return resource_path('muzeum');
    }

    /** @return array<int, array> zbiory posortowane chronologicznie */
    public static function zbiory(): array
    {
        $zbiory = [];
        foreach (glob(self::katalog().'/*.json') ?: [] as $plik) {
            $zbior = json_decode((string) file_get_contents($plik), true);
            if (! is_array($zbior)) {
                continue;
            }
            $zbior['id'] ??= basename($plik, '.json');
            $zbiory[] = $zbior;
        }
        usort($zbiory, fn ($a, $b) => strcmp($a['id'], $b['id']));

        return $zbiory;
    }

    /**
     * Wszystkie eksponaty (protokoły) w kolejności dat, z dołączonymi skanami stron.
     *
     * @return array<int, array>
     */
    public static function eksponaty(): array
    {
        $eksponaty = [];
        foreach (self::zbiory() as $zbior) {
            $strony = collect($zbior['strony'] ?? [])->keyBy('nr');
            foreach ($zbior['protokoly'] ?? [] as $i => $p) {
                $p['kolejnosc'] = $i;
                // dokument bez numeru (np. sprawozdanie) ma w pliku własne "id" i "etykieta"
                $p['id'] = $zbior['id'].'-'.($p['id'] ?? $p['nr']);
                $p['etykieta'] ??= 'Protokół nr '.$p['nr'];
                $p['zbior'] = $zbior['id'];
                $p['zbiorTytul'] = $zbior['tytul'] ?? $zbior['id'];
                $p['rok'] = (int) substr($p['data'], 0, 4);
                $p['dataSlownie'] = self::dataSlownie($p['data']);
                $p['skany'] = collect($p['strony'] ?? [])->map(fn ($nr) => $strony[$nr] ?? null)->filter()->values()->all();
                $p['akapity'] = self::akapity($p['tekst'] ?? '');
                $p['tekst'] = trim(preg_replace('/\{\{strona:\d+\}\}\s*|^>\s?/mu', '', $p['tekst'] ?? '')); // do wyszukiwarki
                $eksponaty[] = $p;
            }
        }
        usort($eksponaty, fn ($a, $b) => [$a['data'], $a['kolejnosc']] <=> [$b['data'], $b['kolejnosc']]);

        return $eksponaty;
    }

    /** @return array<int, array{rok:int, liczba:int}> */
    public static function lata(array $eksponaty): array
    {
        return collect($eksponaty)->groupBy('rok')
            ->map(fn ($grupa, $rok) => ['rok' => (int) $rok, 'liczba' => $grupa->count()])
            ->values()->all();
    }

    /** "1945-11-22" -> "22 listopada 1945"; sam rok lub rok-miesiąc też przechodzą. */
    public static function dataSlownie(string $data): string
    {
        $miesiace = [1 => 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia'];
        $czesci = array_map('intval', explode('-', $data));

        return match (count($czesci)) {
            3 => $czesci[2].' '.$miesiace[$czesci[1]].' '.$czesci[0],
            2 => $miesiace[$czesci[1]].' '.$czesci[0],
            default => (string) $czesci[0],
        };
    }

    /**
     * Transkrypcja -> akapity i listy. Akapity rozdziela pusta linia, linie "1. ..." tworzą listę numerowaną,
     * "- ..." punktowaną, linia zaczynająca się od "> " to podpis pod protokołem, a "{{strona:5}}" oznacza,
     * że dalszy tekst jest na 5. stronie księgi (czytelnia pokazuje wtedy właściwy skan).
     *
     * @return array<int, array{typ:string, strona:?int, tekst?:string, punkty?:array, start?:int}>
     */
    public static function akapity(string $tekst): array
    {
        $bloki = [];
        $strona = null;
        foreach (preg_split('/\n\s*\n/u', trim($tekst)) ?: [] as $blok) {
            $linie = array_values(array_filter(array_map('trim', explode("\n", $blok)), 'strlen'));
            if (! $linie) {
                continue;
            }
            if (preg_match('/^\{\{strona:(\d+)\}\}$/u', $linie[0], $m)) {
                $strona = (int) $m[1];
                $bloki[] = ['typ' => 'strona', 'strona' => $strona];
                continue;
            }
            // "Porządek obrad był następujący:" i pod nim punkty - wstęp osobno, lista osobno
            if (count($linie) > 2 && ! preg_match('/^\d+\.\s/u', $linie[0]) && self::wszystkie(array_slice($linie, 1), '/^\d+\.\s/u')) {
                $bloki[] = ['typ' => 'p', 'strona' => $strona, 'tekst' => array_shift($linie)];
            }
            if (preg_match('/^(\d+)\.\s/u', $linie[0], $m) && self::wszystkie($linie, '/^\d+\.\s/u')) {
                $bloki[] = ['typ' => 'ol', 'strona' => $strona, 'start' => (int) $m[1], 'punkty' => array_map(fn ($l) => preg_replace('/^\d+\.\s*/u', '', $l), $linie)];
            } elseif (self::wszystkie($linie, '/^[–-]\s/u')) {
                $bloki[] = ['typ' => 'ul', 'strona' => $strona, 'punkty' => array_map(fn ($l) => preg_replace('/^[–-]\s*/u', '', $l), $linie)];
            } elseif (self::wszystkie($linie, '/^>\s?/u')) {
                $bloki[] = ['typ' => 'podpis', 'strona' => $strona, 'tekst' => implode("\n", array_map(fn ($l) => preg_replace('/^>\s?/u', '', $l), $linie))];
            } else {
                $bloki[] = ['typ' => 'p', 'strona' => $strona, 'tekst' => implode("\n", $linie)]; // np. punkty a), b) w środku akapitu
            }
        }

        return $bloki;
    }

    private static function wszystkie(array $linie, string $wzor): bool
    {
        foreach ($linie as $linia) {
            if (! preg_match($wzor, $linia)) {
                return false;
            }
        }

        return true;
    }
}
