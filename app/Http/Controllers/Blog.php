<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api;

class Blog extends Controller
{
    private const KATEGORIE = [
        'zdarzenia' => 'Działania ratownicze',
        'kampanie' => 'Kampanie',
        'mdp' => 'MDP',
    ];

    /** Krótki, czysty tekst wpisu do kart (bez HTML, encji i shortcode'ów). */
    public static function zajawka(?string $html, int $slow = 26): string
    {
        $tekst = preg_replace('/\[[^\]]+\]/', ' ', (string) $html);
        $tekst = html_entity_decode(strip_tags(str_replace(['<br', '</p>', '</li>'], [' <br', ' </p>', ' </li>'], $tekst)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $tekst = trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $tekst)));

        return \Illuminate\Support\Str::words($tekst, $slow, '…');
    }

    public static function nazwaKategorii(?string $kategoria): string
    {
        return self::KATEGORIE[mb_strtolower(trim((string) $kategoria))] ?? 'Aktualności';
    }

    /** Imię i nazwisko autora (z pamięcią podręczną na czas żądania). */
    public static function autor($id): string
    {
        static $autorzy = [];
        if (!array_key_exists($id, $autorzy)) {
            $u = DB::table('users')->select('imie', 'nazwisko')->where('id', $id)->first();
            $autorzy[$id] = $u ? trim($u->imie.' '.$u->nazwisko) : '';
        }

        return $autorzy[$id];
    }

    public static function data($wpis): string
    {
        return empty($wpis->created_at) ? '' : \Carbon\Carbon::parse($wpis->created_at)->format('d.m.Y');
    }

    public function blogWpisy(){
        $sql = DB::table('aktualnosci')->orderByDesc('id')->limit(20)->get();
        $ile = DB::table('aktualnosci')->get();
        return view('user.wpisy', [
            'wpisy' => $sql,
            'tytul' => Api::tytulStrony(),
            'wszystkich' => count($ile),
            'co' => 'Wszystkie wpisy'
        ]);
    }

    public function blogWpisPokaz($url){
        $q = DB::table('aktualnosci')->where('url', $url)->first();
        abort_if(!$q, 404);
        return view('user.blogPokazWpis', [
            'q' => $q,
            'tytul' => $q -> tytul.' - OSP Świerzawa',
            'co' => $q -> tytul.' - OSP Świerzawa',
            'autor' => DB::table('users')->where('id', $q -> autor)->first(),
            'inne' => DB::table('aktualnosci')->where('kategoria', $q -> kategoria)->where('url', '!=', $url)->orderByDesc('id')->limit(8)->get(),
            'testy' => DB::table('testy')->inRandomOrder()->limit(3)->get(),
            'zdjecia' => DB::table('aktualnosciGalerie')->where('aktualnosciID', $q -> id)->get(),
            'video' => DB::table('aktualnosciWideo')->where('aktualnosciID', $q -> id)->get()
        ]);
    }
    public function dzialaniaRatownicze(){
        $sql = DB::table('aktualnosci')->where('kategoria', 'Zdarzenia')->orderByDesc('id')->limit(12)->get();
        $ile = DB::table('aktualnosci')->where('kategoria', 'Zdarzenia')->get();
        return view('user.wpisy', [
            'wpisy' => $sql,
            'tytul' => Api::tytulStrony(),
            'wszystkich' => count($ile),
            'co' => 'Działania ratownicze'
        ]);
    }
    public function kampanie(){
        $sql = DB::table('aktualnosci')->where('kategoria', 'Kampanie')->orderByDesc('id')->limit(20)->get();
        $ile = DB::table('aktualnosci')->where('kategoria', 'Kampanie')->get();
        return view('user.wpisy', [
            'wpisy' => $sql,
            'tytul' => Api::tytulStrony(),
            'wszystkich' => count($ile),
            'co' => 'Kampanie społeczne'
        ]);
    }
    public function mdp(){
        $sql = DB::table('aktualnosci')->where('kategoria', 'MDP')->orderByDesc('id')->limit(20)->get();
        $ile = DB::table('aktualnosci')->where('kategoria', 'MDP')->get();
        return view('user.wpisy', [
            'wpisy' => $sql,
            'tytul' => Api::tytulStrony(),
            'wszystkich' => count($ile),
            'co' => 'MDP'
        ]);
    }
    public static function tylkoWstep($wstep){
        $wstep = explode(' ', $wstep);
        if(isset($wstep) && isset($wstep[1])){
            $desc = '';
            for($i=0;$i<10;$i++){
                if($desc == ''){
                    $desc = $wstep[$i];
                }else{
                    $desc = $desc.' '.$wstep[$i];
                }
            }
            $desc = str_replace('<p>', '', $desc);
            $desc = explode('<table', $desc);
            $desc = $desc[0];
            $desc = $desc.'(...)';
            return $desc;
        }else{
            return '(...)';
        }
    }
}
