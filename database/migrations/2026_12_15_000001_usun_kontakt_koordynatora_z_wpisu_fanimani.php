<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Wpis o FaniMani: usuwa blok „W razie problemów!” z kontaktem do koordynatora projektu
 * (od <div class="col-12 bg-light py-5"> do jego zamknięcia). Wycięty HTML trafia
 * do storage/app/kopie/, a down() przywraca go na koniec treści.
 */
return new class extends Migration
{
    private const URL = 'wspieraj-osp-swierzawa-robiac-zakupy-online-program-fanimani-pl';

    private const POCZATEK = '<div class="col-12 bg-light py-5">';

    private function kopia(): string
    {
        return storage_path('app/kopie/fanimani-blok-koordynatora.html');
    }

    public function up(): void
    {
        $wpis = DB::table('aktualnosci')->where('url', self::URL)->first();
        if (!$wpis) {
            return;
        }
        $tresc = (string) $wpis->tresc;
        $start = strpos($tresc, self::POCZATEK);
        if ($start === false) {
            return;
        }

        // koniec bloku = zamknięcie tego samego <div> (liczymy zagnieżdżenia)
        $koniec = null;
        $glebokosc = 0;
        preg_match_all('#<(/?)div\b[^>]*>#i', $tresc, $znaczniki, PREG_OFFSET_CAPTURE, $start);
        foreach ($znaczniki[0] as $i => [$znacznik, $pozycja]) {
            $glebokosc += $znaczniki[1][$i][0] === '/' ? -1 : 1;
            if ($glebokosc === 0) {
                $koniec = $pozycja + strlen($znacznik);
                break;
            }
        }
        // niedomknięty blok (HTML z edytora) - biegnie do końca treści
        $koniec ??= strlen($tresc);

        // razem z blokiem znikają puste akapity tuż przed nim
        $przed = substr($tresc, 0, $start);
        $bezPustych = preg_replace('#(?:\s*<p\b[^>]*>\s*(?:<br\s*/?>\s*)*</p>)+\s*$#i', '', $przed);
        $usuniete = substr($przed, strlen($bezPustych)).substr($tresc, $start, $koniec - $start);

        @mkdir(dirname($this->kopia()), 0775, true);
        file_put_contents($this->kopia(), $usuniete);

        DB::table('aktualnosci')->where('id', $wpis->id)->update([
            'tresc' => rtrim($bezPustych).substr($tresc, $koniec),
        ]);
    }

    public function down(): void
    {
        if (!is_file($this->kopia())) {
            return;
        }
        $wpis = DB::table('aktualnosci')->where('url', self::URL)->first();
        if ($wpis && !str_contains((string) $wpis->tresc, self::POCZATEK)) {
            DB::table('aktualnosci')->where('id', $wpis->id)->update([
                'tresc' => $wpis->tresc.file_get_contents($this->kopia()),
            ]);
        }
    }
};
