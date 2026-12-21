<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDO;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;
class Glowna extends Controller
{
    public function nowyUser(){
        $hasloNowe = Hash::make('WK');
        $sql = DB::table('users')->where('id', 6)->first();
        DB::table('users')->where('id', 6)->update([
            'password' => $hasloNowe
        ]);
    }
    /**
     * Pełny adres obrazka og:image dla bieżącej strony. Widok może podać własny przez $ogObraz
     * (np. wygenerowaną grafikę) - wtedy ta funkcja nie jest wołana.
     */
    public static function ogObraz(): string
    {
        $u1 = (string) request()->segment(1);
        $u2 = (string) request()->segment(2);
        $zdjecie = null;
        if ($u1 === 'konkurs' && $u2 !== '') {
            $zdjecie = DB::table('testy')->where('url', $u2)->value('zdjecie');
        } elseif ($u1 === 'b' && $u2 !== '') {
            $zdjecie = DB::table('aktualnosci')->where('url', $u2)->value('zdjecie');
        } elseif ($u1 !== '') {
            // podstrony z bazy (historia, statut, wsparcie, ...) - zdjęcie ustawione w panelu
            $zdjecie = DB::table('podstrony')->where('url', $u1)->value('zdjecie');
        }
        if (empty($zdjecie)) {
            $zdjecie = '/upload/osp.jpg';
        }
        return str_starts_with($zdjecie, 'http') ? $zdjecie : url($zdjecie);
    }
    public function politykaPrywatnosci(){
        return view('user.politykaPrywatnosci', [
            'q' => DB::table('podstrony')->where('url', 'polityka-prywatnosci')->first(),
            'tytul' => 'Polityka prywatności'
        ]);
    }
    public function wysylkaWynikow(){
        $kolejka = DB::table('testy_wysylka_wynikow')->select('testy_id')->distinct()->get();
        $wyslane = 0;
        foreach($kolejka as $q){
            $idTestu = $q -> testy_id;
            $wynik = DB::table('testy_wyniki')->where('id', $idTestu)->first();
            if(!$wynik || $wynik -> mail == ''){
                DB::table('testy_wysylka_wynikow')->where('testy_id', $idTestu)->delete();
                continue;
            }
            $wyniki = Konkursy::wynikiTestu($wynik);

            $pierwsze = $wyniki['lista'][0]['pytanie'] ?? '';
            $pytanie = DB::table('testy_pytania')->where('pytanie', $pierwsze)
                ->orWhere('pytanie', 'LIKE', '%'.$pierwsze)->first();
            $test = $pytanie ? DB::table('testy')->where('id', $pytanie -> testy_id)->first() : null;

            $html = view('mail.wynikiTestu', [
                'wyniki' => $wyniki,
                'test' => $test,
                'strona' => rtrim(config('app.url'), '/'),
            ])->render();

            $temat = 'Twój wynik testu wiedzy OSP Świerzawa: '.$wyniki['punkty'].'/'.$wyniki['naIle'];
            if(Mailing::mail($wynik -> mail, $temat, $html)){
                DB::table('testy_wysylka_wynikow')->where('testy_id', $idTestu)->delete();
                $wyslane++;
            }
        }
        return ['wyslane' => $wyslane];
    }
    public static function tablicaIkon(){
        $tab = [
            'doc' => 'doc.jpg',
            'docx' => 'docx.jpg',
            'jpg' => 'jpg.jpg',
            'pdf' => 'pdf.jpg',
            'xls' => 'xls.jpg',
            'zip' => 'zip.jpg'
        ];
        return $tab;
    }
    public function pobierzStarsze(){
        if((request()->input('klucz')) !== 'fsa53rasfa'){
            return ['status' => 'Brak autoryzacji'];
        }
        $kategorie = ['dzialania-ratownicze' => 'Zdarzenia', 'kampanie' => 'Kampanie', 'MDP' => 'MDP'];
        $zapytanie = DB::table('aktualnosci');
        $sciezka = (string) request()->input('url');
        if(isset($kategorie[$sciezka])){
            $zapytanie->where('kategoria', $kategorie[$sciezka]);
        }
        $wszystkich = (clone $zapytanie)->count();
        $wpisy = $zapytanie->orderByDesc('id')->offset(max(0, (int) request()->input('pomin')))->limit(12)->get();
        $html = '';
        foreach($wpisy as $wpis){
            $html .= '<div class="wpisBlog">'.view('user.partials.kartaWpisu', ['wpis' => $wpis])->render().'</div>';
        }
        return [
            'wynik' => $html,
            'ileWszystkich' => $wszystkich
        ];
    }
    public function dokumenty(){
        return view('user.dokumenty', [
            'dokumenty' => DB::table('dokumenty')->orderByDesc('id')->get(),
            'tytul' => 'Dokumenty',
            'ikony' => Glowna::tablicaIkon()
        ]);
    }
    public function kontaktPOST(){
        $score = RecaptchaV3::verify(request()->get('g-recaptcha-response'), 'register');
        if($score > 0.7) {
        $imie = (string) request()->input('imie', '');
        $email = (string) request()->input('email', '');
        $telefon = (string) request()->input('telefon', '');
        $tresc = (string) request()->input('tresc', '');
        $html = '
            <html
                <head>
                    <title>Nowa wiadomość ze strony osp-swierzawa.pl</title>
                </head>
                <body style="width:100%; text-align:center;">
                    <div style="width:50%; margin-left:25%">
                        <img src="https://osp-swierzawa.pl/assets/images/logo.png alt="" style="margin:auto;"/>
                    </div>
                    <div style="width:50%; margin-left:25%; text-align:center;">
                        <b>Imie:</b> '.e($imie).'<br />
                        <b>Adres e-mail:</b> '.e($email).'<br />
                        <b>Telefon:</b> '.e($telefon ?: '-').'<br />
                        <b>Treść:</b><br /><br /> '.nl2br(e($tresc)).'<br />
                    </div>
                </body>
            </html>
        ';
        $temat = 'Nowa wiadomość na OSP-swierzawa.pl';
        $do_kogo = '998waldek@wp.pl';
        Mailing::mail($do_kogo, $temat, $html);
        $do_kogo = 'mateusz@rataq.pl';
        Mailing::mail($do_kogo, $temat, $html);
        DB::table('wiadomosci')->insert([
            'id' => null,
            'imie' => $imie,
            'email' => $email,
            'telefon' => $telefon,
            'tresc' => $tresc,
            'kiedy' => date("Y-m-d H:i:s"),
            'ip' => request()->ip()
        ]);
        $komunikat = '
            <div class="osp-alert" role="status">
                <h3>Dziękujemy za wiadomość!</h3>
                <p>Odpowiemy najszybciej, jak to możliwe. W sytuacji zagrożenia dzwoń pod numer alarmowy 112.</p>
            </div>
        ';
    }else{
        $komunikat = '
            <div class="osp-alert osp-alert-blad" role="alert">
                <h3>Nie udało się wysłać wiadomości</h3>
                <p>Zabezpieczenie antyspamowe odrzuciło formularz. Spróbuj ponownie albo napisz bezpośrednio na biuro@osp-swierzawa.pl.</p>
            </div>
        ';
    }
        return redirect('/kontakt')->with('komunikat', $komunikat);
    }
    public function kontakt(){
        return view('user.kontakt', [
            'tytul' => 'Kontakt z nami',
            'komunikat' => session('komunikat')
        ]);
    }
    public function jakoscPowietrza(){
        return view('user.podstrona', [
            'tytul' => 'Jakość powietrza w Świerzawie',
            'q' => DB::table('podstrony')->where('url', 'jakosc-powietrza')->first()
        ]);
    }
    public function wsparcie(){
        return view('user.wsparcie', [
            'tytul' => 'Wesprzyj OSP Świerzawa – 1,5% podatku, darowizna, FaniMani',
            'opisStrony' => 'Jak wesprzeć OSP Świerzawa: 1,5% podatku w PIT (KRS 0000116212, cel szczegółowy: OSP Świerzawa 59-540), darowizna przelewem lub zakupy z FaniMani.pl.',
        ]);
    }
    public function harmonogramZebran2026(){
        // Harmonogram walnych zebrań sprawozdawczych za 2026 r. (ZMG OSP RP w Świerzawie, pismo z 08.12.2026)
        $zebrania = [
            ['Stara Kraśnica', '2027-01-09 19:00', 'Sala WDK'],
            ['Świerzawa', '2027-01-30 17:00', 'Remiza OSP'],
            ['Rzeszówek', '2027-01-30 19:00', 'Sala WDK'],
            ['Podgórki', '2027-02-06 17:00', 'Remiza OSP'],
            ['Lubiechowa', '2027-02-06 19:00', 'Sala WDK'],
            ['Dobków', '2027-02-13 17:00', 'Remiza OSP'],
            ['Sokołowiec', '2027-02-20 17:00', 'Remiza OSP'],
            ['Rząśnik', '2027-02-20 19:00', 'Sala WDK'],
        ];
        $strefa = 'Europe/Warsaw';
        $teraz = \Carbon\Carbon::now($strefa);
        $lista = [];
        $nastepneOznaczone = false;
        foreach ($zebrania as [$jednostka, $termin, $miejsce]) {
            $data = \Carbon\Carbon::parse($termin, $strefa)->locale('pl');
            // zebranie uznajemy za zakończone 3 godziny po rozpoczęciu
            $odbyte = $teraz->greaterThan($data->copy()->addHours(3));
            $najblizsze = !$odbyte && !$nastepneOznaczone;
            $nastepneOznaczone = $nastepneOznaczone || $najblizsze;
            $lista[] = compact('jednostka', 'data', 'miejsce', 'odbyte', 'najblizsze');
        }
        return view('user.harmonogramZebran', [
            'tytul' => 'Harmonogram walnych zebrań OSP 2026 – gmina Świerzawa',
            'opisStrony' => 'Terminy i miejsca walnych zebrań sprawozdawczych za 2026 r. w jednostkach OSP z terenu Miasta i Gminy Świerzawa (styczeń–luty 2027).',
            'zebrania' => $lista,
            'prowadzacy' => 'Waldemar Kwieciński / Sławomir Gołuch',
            'skan' => '/pdf/harmonogram-zebran-2026.jpg',
            'ogObraz' => url('/assets/images/og/harmonogram-zebran-2026.jpg'),
            'ogObrazAlt' => 'Harmonogram walnych zebrań sprawozdawczych OSP za 2026 r. – terminy w 8 jednostkach gminy Świerzawa',
            'ogObrazWymiary' => [1200, 630],
        ]);
    }
    public function podstrony(){
        $url = request()->segment(1);
        $q = DB::table('podstrony')->where('url', $url)->first();
        // historia to wirtualne muzeum (skany protokołów z resources/muzeum); z treści podstrony w panelu bierzemy poczet prezesów
        if ($url === 'historia' && $q) {
            $eksponaty = \App\Support\Muzeum::eksponaty();
            if ($eksponaty) {
                return view('user.historia', [
                    'q' => $q,
                    'tytul' => 'Wirtualne muzeum – historia OSP Świerzawa od 1945 roku',
                    'opisStrony' => 'Skany i transkrypcje oryginalnych protokołów Ochotniczej Straży Pożarnej w Świerzawie (dawniej Szunów) od zebrania założycielskiego 22 listopada 1945 roku.',
                    'ogObraz' => url('/assets/images/og/muzeum-historia.jpg'),
                    'ogObrazAlt' => 'Fragment pierwszego protokołu OSP w Szunowie z 22 listopada 1945 r. – Wirtualne muzeum OSP Świerzawa',
                    'ogObrazWymiary' => [1200, 630],
                    'eksponaty' => $eksponaty,
                    'lata' => \App\Support\Muzeum::lata($eksponaty),
                    'prezesi' => \App\Support\Historia::prezesi((string) $q->tresc),
                ]);
            }
        }
        return view('user.podstrona', [
            'q' => $q,
            'tytul' => $q -> tytul
        ]);
    }
    public function statystyki(){
        // Statystyki działań jednostki z API OSPanel - tylko bieżący rok, w podziale na kategorie.
        // Token Sanctum -> GET /statistics/actions, ID + klucz klienta -> POST /website/stats z parametrem year
        // (odpowiedź z polem "actions"; starsza wersja endpointu zwraca tylko sumy ze wszystkich lat - pomijamy je).
        $rok = (int) date('Y');
        $url = rtrim(config('services.ospanel.url'), '/');
        $token = config('services.ospanel.token');
        $id = config('services.ospanel.id');
        $klucz = config('services.ospanel.key');

        // null (błąd API) nie zostaje w cache, ale przez 10 min nie odpytujemy API ponownie,
        // żeby niedziałający OSPanel (timeout 2x5 s) nie spowalniał każdego wejścia na stronę główną
        $kluczBledu = 'statystyki-ospanel-blad-'.$rok;
        if (\Cache::has($kluczBledu)) {
            return ['lista' => [], 'podpis' => '', 'lacznie' => 0, 'rok' => $rok];
        }
        $wynik = \Cache::remember('statystyki-ospanel-rok-'.$rok.'-'.md5($token.$id), 3600, function () use ($rok, $url, $token, $id, $klucz) {
            $proby = [];
            if($token){
                $proby['kategorie'] = fn() => \Http::withToken($token)->acceptJson()->timeout(5)
                    ->get($url.'/statistics/actions', ['year' => $rok]);
            }
            if($id && $klucz){
                $proby['sumy'] = fn() => \Http::withBasicAuth($id, $klucz)->acceptJson()->timeout(5)
                    ->post($url.'/website/stats', ['year' => $rok]);
            }
            if(!$proby){
                \Log::warning('Statystyki OSPanel: brak OSPANEL_API_ID/OSPANEL_API_KEY w .env');
                return null;
            }
            // token (jeśli jest) ma pierwszeństwo; gdy nie zadziała, próbujemy ID + klucz
            foreach($proby as $rodzaj => $zapytanie){
                try {
                    $odp = $zapytanie();
                } catch (\Throwable $e) {
                    \Log::warning('Statystyki OSPanel ('.$rodzaj.') niedostępne: '.$e->getMessage());
                    continue;
                }
                $dane = $rodzaj == 'kategorie' ? $odp->json('data') : $odp->json('actions');
                if($rodzaj == 'sumy' && $odp->successful() && !is_array($dane)){
                    \Log::warning('Statystyki OSPanel: /website/stats nie zwraca danych za rok (brak pola "actions") - wymagana aktualizacja API OSPanel');
                    continue;
                }
                if($odp->successful() && is_array($dane)){
                    return $dane;
                }
                \Log::warning('Statystyki OSPanel ('.$rodzaj.'): HTTP '.$odp->status().' '.mb_substr($odp->body(), 0, 300));
            }
            return null;
        });

        if (!$wynik) {
            \Cache::put($kluczBledu, true, 600);
        }
        $lista = [];
        $podpis = '';
        $lacznie = 0;
        if($wynik){
            // gospodarcze_platne to podzbiór gospodarcze - nie sumujemy
            $kategorie = [
                'pozar' => 'Pożary',
                'miejscowe_zagrozenie' => 'Miejscowe zagrożenia',
                'falszywy_alarm' => 'Alarmy fałszywe',
                'cwiczenia' => 'Ćwiczenia',
                'gospodarcze' => 'Działania gospodarcze',
                'inspekcje' => 'Inspekcje',
            ];
            foreach($kategorie as $klucz => $nazwa){
                if((int) ($wynik[$klucz] ?? 0) > 0){
                    $lista[] = ['kategoria' => $nazwa, 'iloscDzialan' => (int) $wynik[$klucz]];
                }
            }
            $lacznie = (int) ($wynik['total'] ?? array_sum(array_column($lista, 'iloscDzialan')));
            $podpis = 'Działania w '.$rok.' r. – łącznie '.$lacznie;
        }
        return ['lista' => $lista, 'podpis' => $podpis, 'lacznie' => $lacznie, 'rok' => $rok];
    }
    public function import(){
        $plik = file_get_contents('OSP-wpisy.xml');
        $wpisy = explode('<post>', $plik);
        for($i=1;$i<count($wpisy);$i++){
            $wpis = explode('</post>', $wpisy[$i]);
            $wpis = $wpis[0];
            $autorImie = explode('<AuthorFirstName>', $wpis);
            $autorImie = explode('</AuthorFirstName>', $autorImie[1]);
            $autorImie = $autorImie[0];
            
            $autorNazwisko = explode('<AuthorLastName>', $wpis);
            $autorNazwisko = explode('</AuthorLastName>', $autorNazwisko[1]);
            $autorNazwisko = $autorNazwisko[0];
            
            $autorNazwa = explode('<AuthorUsername>', $wpis);
            $autorNazwa = explode('</AuthorUsername>', $autorNazwa[1]);
            $autorNazwa = $autorNazwa[0];
            
            $autor = Glowna::kontoUsera($autorImie, $autorNazwisko, $autorNazwa);

            $tytul = explode('<Title>', $wpis);
            $tytul = explode('</Title>', $tytul[1]);
            $tytul = $tytul[0];

            $url = explode('<Permalink>', $wpis);
                $url = explode('</Permalink>', $url[1]);
                $url = $url[0];
                $url = explode('/', $url);
                $elementURL = count($url);
                $elementURL = $elementURL - 1;
                if($url[$elementURL] == ''){
                    $elementURL = $elementURL - 1;
                }
                $url = $url[$elementURL];
            $tresc = explode('<Content>', $wpis);
            $tresc = explode('</Content>', $tresc[1]);
            $tresc = $tresc[0];
            $tresc = str_replace('<![CDATA[', '', $tresc);
            $tresc = str_replace(']]>', '', $tresc);

            $poprzedni_url = '';
            
            $zdjecia = explode('<ImageURL>', $wpis);
            $zdjecia = explode('</ImageURL>', $zdjecia[1]);
            $zdjecia = $zdjecia[0];

            $zdjecia = Glowna::pobierzZdjecia($zdjecia);
            if(isset($zdjecia[0]) && $zdjecia[0] != ''){
                $zdjecie = $zdjecia[0];
            }else{
                $zdjecie = '/upload/brak.png';
            }
            
            $kategoria = explode('<Kategorie>', $wpis);
            $kategoria = explode('</Kategorie>', $kategoria[1]);
            $kategoria = $kategoria[0];
            $kategoria = str_replace('<![CDATA', '', $kategoria);
            $kategoria = str_replace(']]>', '', $kategoria);
            $kategoria = explode('>', $kategoria);
            $kategoria = $kategoria[0];
            
            $zalaczniki = explode('<AttachmentURL>', $wpis);
            $zalaczniki = explode('</AttachmentURL>', $zalaczniki[1]);
            $zalaczniki = $zalaczniki[0];
            $zalaczniki = Glowna::doZalacznikow($zalaczniki);

            DB::table('aktualnosci')->insert([
                'id' => null,
                'tytul' => $tytul,
                'url' => $url,
                'poprzedni_url' => $poprzedni_url,
                'tresc' => $tresc,
                'zdjecie' => $zdjecie,
                'kategoria' => $kategoria,
                'autor' => $autor,
                'zalaczniki' => $zalaczniki
            ]);

            $sql = DB::table('aktualnosci')->orderByDesc('id')->first();
            for($g=1;$g<count($zdjecia);$g++){
                Glowna::doGalerii($zdjecia[$g], $tytul, $sql -> id);
            }
            
            
            echo $tresc;

        }
    }
    public function doZalacznikow($zalaczniki){
        $zalaczniki = explode('|', $zalaczniki);
        $lista = '';
        for($h=0;$h<count($zalaczniki);$h++){
            $zalacznik = $zalaczniki[$h];
            if($zalacznik != ''){
            $zapisz = explode('/', $zalacznik);
                $elementZalacznik = count($zapisz);
                $elementZalacznik = $elementZalacznik - 1;
            $zapisz = $zapisz[$elementZalacznik];
            $zapisz = 'upload/zalaczniki/'.$zapisz;
            if(!copy($zalacznik, $zapisz)){
            }else{
                if($lista == ''){
                    $lista = '/'.$zapisz;
                }else{
                    $lista = $lista.',/'.$zapisz;
                }
            }
        }
        }
        return $lista;
    }
    public function doGalerii($fota, $tytul, $id){
        DB::table('aktualnosci_zdjecia')->insert([
            'id' => null,
            'aktualnosci_id' => $id,
            'zdjecie' => $fota,
            'alt' => $tytul
        ]);
    }
    public function pobierzZdjecia($zdjecia){
        $zdjecia = explode('|', $zdjecia);
        $lista = [];
        for($j=0;$j<count($zdjecia);$j++){
            $fota = $zdjecia[$j];
            if($fota != '' && strpos($fota, " ") == false){
            $zapisz = explode('/', $fota);
                $elementFota = count($zapisz);
                $elementFota = $elementFota - 1;
            $zapisz = $zapisz[$elementFota];
            $zapisz = 'upload/blog/'.$zapisz;
            echo $fota.'<br />'.$zapisz.'<br /><br />';
            if(!copy($fota, $zapisz)){
                return 'Problem z wgraniem zdjęć';
            }else{
                array_push($lista, '/'.$zapisz);
            }
        }
        }
        return $lista;
    }
    public function kontoUsera($imie, $nazwisko, $nazwa){
        $sql = DB::table('users')->where('imie', $imie)->where('nazwisko', $nazwisko)->get();
        if(count($sql) > 0){
            //juz jest
            return $sql[0] -> id;
        }else{
            $noweHaslo = $imie.$nazwisko;
            DB::table('users')->insert([
                'id' => null,
                'name' => $nazwa,
                'email' => $nazwa,
                'email_verified_at' => null,
                'password' => Hash::make($noweHaslo),
                'remember_token' => null,
                'created_at' => null,
                'updated_at' => null,
                'imie' => $imie,
                'nazwisko' => $nazwisko
            ]);
            $sql = DB::table('users')->orderByDesc('id')->first();
            return $sql -> id;
        }
    }
    public function generuj(){
        return view('user/glowna', [
            'tytul' => Api::tytulStrony(),
            'slider' => DB::table('aktualnosci')->orderByDesc('id')->limit(5)->get(),
            'kampanie' => DB::table('aktualnosci')->where('kategoria', 'Kampanie')->orderByDesc('id')->limit(12)->get(),
            'filmy' => DB::table('video')->inRandomOrder()->limit(10)->get(),
            'ostatnieWideo' => DB::table('video')->orderByDesc('id')->first(),
            'najnowsze' => DB::table('aktualnosci')->orderByDesc('id')->limit(6)->get(),
            'statystyki' => Glowna::statystyki(),
            'testy' => DB::table('testy')->orderByDesc('id')->limit(3)->get(),
        ]);
    }

    public function sitemap()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1));
        $sitemap->add(Url::create('/dokumenty')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        $sitemap->add(Url::create('/kontakt')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        $sitemap->add(Url::create('/dzialania-ratownicze')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        $sitemap->add(Url::create('/MDP')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        $sitemap->add(Url::create('/kampanie')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        $sitemap->add(Url::create('/harmonogram-zebran-2026')
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                ->setPriority(0.6));
        foreach(\DB::table('aktualnosci')->orderByDesc('id')->get() as $news){
            $sitemap->add(Url::create('/b/'.$news->url)
                    ->setLastModificationDate(now())
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
                    ->setPriority(0.6));
        }
        $sitemap->writeToFile(public_path('sitemap.xml'));
        $xml = file_get_contents(public_path('sitemap.xml'));

        return $xml;
    }
}
