<?php

namespace App\Support;

/**
 * Poczet prezesów do wirtualnego muzeum (/historia). Lista dalej edytuje się w panelu jako treść podstrony
 * "historia": linia "Prezesi" i pod nią wiersze "1945 – 1946 Bolesław Moskwa – uwaga".
 * Same protokoły przeniosły się do App\Support\Muzeum (skany + transkrypcje).
 */
class Historia
{
    /** @return array<int, array{lata:string, osoba:string, uwaga:?string}> */
    public static function prezesi(string $html): array
    {
        $html = preg_replace('#<(br|/p|/div|/li|/h[1-6]|/tr)\b[^>]*>#i', "\n", $html);
        $tekst = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $tekst = preg_replace('/[ \t]+/u', ' ', str_replace(["\u{00A0}", "\r"], [' ', ''], $tekst));

        if (! preg_match('/^\s*Prezesi\b.*$/mu', $tekst, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }
        $prezesi = [];
        foreach (explode("\n", substr($tekst, $m[0][1] + strlen($m[0][0]))) as $linia) {
            if (! preg_match('/^\s*(\d{4})\s*[–-]\s*(\d{4})?\s*(.+)$/u', $linia, $p)) {
                continue;
            }
            $osoba = trim($p[3]);
            $uwaga = null;
            if (preg_match('/^(.+?)\s+[–-]\s+(.+)$/u', $osoba, $u)) {
                [$osoba, $uwaga] = [$u[1], $u[2]];
            }
            $lata = $p[1].($p[2] === '' ? '–' : ($p[2] === $p[1] ? '' : '–'.$p[2]));
            $prezesi[] = ['lata' => $lata, 'osoba' => $osoba, 'uwaga' => $uwaga];
        }

        return $prezesi;
    }
}
