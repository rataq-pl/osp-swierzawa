<?php

namespace App\Support;

/**
 * Podstrona /historia: treść (przepisane protokoły z lat 1945-46) dalej edytuje się w panelu
 * jako zwykłą podstronę. Tu rozbijamy ją na protokoły i poczet prezesów, a do każdego protokołu
 * dokładamy krótki opis i ciekawostkę (OPISY). Nowe protokoły dopisane w panelu pojawią się
 * na osi czasu automatycznie - z samym tekstem, dopóki nie dostaną opisu tutaj.
 */
class Historia
{
    public const OPISY = [
        1 => [
            'data' => '22 listopada 1945',
            'tytul' => 'Zebranie założycielskie',
            'miejsce' => 'Świetlica stołówki miejskiej',
            'obecni' => null,
            'opis' => 'Na zebranie obywatelskie przyjechał Komendant Powiatowy Straży Pożarnych ze Złotoryi Jan Kot z zastępcą Ignacym Kurkiewiczem. Wybrano pierwszy zarząd: prezes Nowacki, naczelnik Józef Nawrot, sekretarz Czesław Polański.',
            'ciekawostka' => 'Przyszło tak mało osób, że zebranie trzeba było powtórzyć już następnego dnia.',
        ],
        2 => [
            'data' => '23 listopada 1945',
            'tytul' => 'Pierwszy prezes i 21 ochotników',
            'miejsce' => 'Świetlica stołówki miejskiej',
            'obecni' => null,
            'opis' => 'Prezes Nowacki zrezygnował. Jednogłośnie wybrano Bolesława Moskwę, a skarbnikiem został Marian Okoń. Do straży zapisało się 21 członków czynnych.',
            'ciekawostka' => 'Nowacki to najkrócej urzędujący prezes w historii jednostki – pełnił funkcję jeden dzień.',
        ],
        3 => [
            'data' => '27 listopada 1945',
            'tytul' => 'Pierwsza sekcja',
            'miejsce' => 'Świetlica stołówki miejskiej',
            'obecni' => 22,
            'opis' => 'Spośród 22 obecnych wybrano pierwszą sekcję – dziesięciu ochotników, od których zaczęła się służba straży w Szunowie.',
            'ciekawostka' => 'W protokole zachowała się imienna lista wszystkich dziesięciu pierwszych strażaków.',
        ],
        4 => [
            'data' => '13 lutego 1946',
            'tytul' => 'Zabawa, składki i nowi strażacy',
            'miejsce' => 'Restauracja „Pionier”',
            'obecni' => 18,
            'opis' => 'Skarbnikiem został Jan Pietrzak, do sekcji przyjęto Teofila Torkę i Bronisława Mirka. Zabawa taneczna przyniosła 1647 zł obrotu, a burmistrz Włodzimierz Rytel dołożył 500 zł.',
            'ciekawostka' => 'Strażacy z 1. sekcji zażądali, żeby komendant urządzał ćwiczenia – albo ustąpił. Uchwalono też składkę: co najmniej 20 zł miesięcznie od członków wspierających.',
        ],
        5 => [
            'data' => '8 marca 1946',
            'tytul' => 'Ćwiczenia w każdy piątek',
            'miejsce' => 'Restauracja „Pionier”',
            'obecni' => 10,
            'opis' => 'Postanowiono, że ćwiczenia ze sprzętem będą się odbywać raz w tygodniu – w piątek o 18.00. Komendant Józef Nawrot chciał zrezygnować, ale członkowie jednogłośnie poprosili, żeby został.',
            'ciekawostka' => 'Prezes Moskwa apelował, by „wytężyć swoje siły wobec tak pięknego i trudnego zadania”.',
        ],
        6 => [
            'data' => '23 sierpnia 1946',
            'tytul' => 'Zebranie nadzwyczajne',
            'miejsce' => 'Sala posiedzeń w ratuszu',
            'obecni' => 24,
            'opis' => 'Obradom przewodniczył burmistrz. Wybrano komisję rewizyjną, uzupełniono drugą sekcję, a komendantem został Ignacy Rydzyński. Magistrat miał przekazać listę mężczyzn do 55 lat, którzy raz w miesiącu odbywaliby ćwiczenia.',
            'ciekawostka' => 'W kasie straży było 19 zł. Do pożaru jeździło się końmi miejskimi – a gdy ich zabrakło, strażacy mogli wziąć konie burmistrza.',
        ],
        7 => [
            'data' => '3 września 1946',
            'tytul' => 'Walne zgromadzenie',
            'miejsce' => null,
            'obecni' => null,
            'opis' => 'Pierwsze walne zgromadzenie jednostki, z udziałem burmistrza Włodzimierza Rytla i komendanta powiatowego Jana Kota.',
            'ciekawostka' => null,
        ],
    ];

    public const LICZBY = [
        ['1945', 'rok założenia jednostki'],
        ['21', 'członków czynnych na start'],
        ['10', 'ochotników w pierwszej sekcji'],
        ['19 zł', 'w kasie straży w sierpniu 1946'],
    ];

    /**
     * @return array{protokoly: array<int, array{nr:int, podtytul:?string, bloki:array}>, prezesi: array<int, array{lata:string, osoba:string, uwaga:?string}>, ciagDalszy: bool}
     */
    public static function parsuj(string $html): array
    {
        $linie = self::naLinie($html);
        $tekst = implode("\n", $linie);

        $wynik = ['protokoly' => [], 'prezesi' => [], 'ciagDalszy' => false];

        // poczet prezesów na końcu treści
        if (preg_match('/^Prezesi\b.*$/mu', $tekst, $m, PREG_OFFSET_CAPTURE)) {
            $prezesi = substr($tekst, $m[0][1] + strlen($m[0][0]));
            $tekst = substr($tekst, 0, $m[0][1]);
            foreach (explode("\n", $prezesi) as $linia) {
                if (preg_match('/^(\d{4})\s*[–-]\s*(\d{4})?\s*(.+)$/u', $linia, $p)) {
                    $osoba = trim($p[3]);
                    $uwaga = null;
                    if (preg_match('/^(.+?)\s+[–-]\s+(.+)$/u', $osoba, $u)) {
                        [$osoba, $uwaga] = [$u[1], $u[2]];
                    }
                    $lata = $p[1].($p[2] !== '' && $p[2] !== $p[1] ? '–'.$p[2] : ($p[2] === $p[1] ? '' : '–'));
                    $wynik['prezesi'][] = ['lata' => $lata, 'osoba' => $osoba, 'uwaga' => $uwaga];
                }
            }
        }

        if (preg_match('/^\(?\s*cdn\b/imu', $tekst, $m, PREG_OFFSET_CAPTURE)) {
            $wynik['ciagDalszy'] = true;
            $tekst = substr($tekst, 0, $m[0][1]);
        }

        $czesci = preg_split('/Protokół\s+nr\s*(\d+)/u', $tekst, -1, PREG_SPLIT_DELIM_CAPTURE);
        $wstep = trim($czesci[0] ?? '');
        for ($i = 1; $i + 1 < count($czesci); $i += 2) {
            $nr = (int) $czesci[$i];
            $linie = array_values(array_filter(array_map('trim', explode("\n", $czesci[$i + 1])), 'strlen'));

            $podtytul = null;
            if ($linie && preg_match('/^Zebrani/u', $linie[0]) && mb_strlen($linie[0]) < 160) {
                $podtytul = array_shift($linie);
            } elseif ($nr === 1 && $wstep !== '' && mb_strlen($wstep) < 160) {
                $podtytul = $wstep; // w pierwszym protokole tytuł stoi przed numerem
            }
            if ($podtytul !== null && $linie && preg_match('/^Zebrani/u', $podtytul) && preg_match('/^[–-]?\s*Walnego/u', $linie[0])) {
                $podtytul .= ' '.array_shift($linie);
            }

            $wynik['protokoly'][$nr] = [
                'nr' => $nr,
                'podtytul' => $podtytul ? rtrim($podtytul, " .") : null,
                'bloki' => self::bloki($linie),
            ];
        }
        ksort($wynik['protokoly']);

        return $wynik;
    }

    /** HTML z edytora -> czyste linie tekstu (bez twardych spacji i wcięć robionych spacjami). */
    private static function naLinie(string $html): array
    {
        $html = preg_replace('#<(br|/p|/div|/li|/h[1-6]|/tr)\b[^>]*>#i', "\n", $html);
        $tekst = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $tekst = str_replace(["\u{00A0}", "\r"], [' ', ''], $tekst);
        $tekst = preg_replace('/[ \t]+/u', ' ', $tekst);
        // tytuł pierwszego protokołu i numer bywają w jednej linii
        $tekst = preg_replace('/\s*(Protokół\s+nr\s*\d+)/u', "\n$1\n", $tekst);

        return array_values(array_filter(array_map('trim', explode("\n", $tekst)), 'strlen'));
    }

    /** Linie protokołu -> akapity i listy numerowane / punktowane. */
    private static function bloki(array $linie): array
    {
        $bloki = [];
        foreach ($linie as $linia) {
            if (preg_match('/^(\d+)\.\s*(.+)$/u', $linia, $m)) {
                $ostatni = end($bloki);
                if ($ostatni && $ostatni['typ'] === 'ol') {
                    $bloki[key($bloki)]['punkty'][] = $m[2];
                } else {
                    $bloki[] = ['typ' => 'ol', 'start' => (int) $m[1], 'punkty' => [$m[2]]];
                }
            } elseif (preg_match('/^[–-]\s*(.+)$/u', $linia, $m)) {
                $ostatni = end($bloki);
                if ($ostatni && $ostatni['typ'] === 'ul') {
                    $bloki[key($bloki)]['punkty'][] = $m[1];
                } else {
                    $bloki[] = ['typ' => 'ul', 'punkty' => [$m[1]]];
                }
            } else {
                $bloki[] = ['typ' => 'p', 'tekst' => $linia];
            }
        }

        return $bloki;
    }
}
