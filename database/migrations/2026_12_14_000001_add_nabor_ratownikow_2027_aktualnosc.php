<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const URL = 'dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem';

    public function up(): void
    {
        if (DB::table('aktualnosci')->where('url', self::URL)->exists()) {
            return;
        }

        $tresc = <<<'HTML'
<p><strong>Chcesz pomagać innym, nauczyć się ratować życie i działać w zgranej drużynie? To dobry moment, żeby dołączyć do Ochotniczej Straży Pożarnej w Świerzawie!</strong></p>

<p>Komenda Powiatowa PSP w Złotoryi organizuje <strong>Szkolenie podstawowe strażaka ratownika OSP</strong>, które odbędzie się <strong>od 29 stycznia do 14 marca 2027 r.</strong> Ukończenie tego kursu jest pierwszym krokiem do udziału w działaniach ratowniczych razem z naszą jednostką.</p>

<h3>Czego się nauczysz?</h3>
<ul>
    <li>podstawowych czynności z zakresu ratownictwa technicznego,</li>
    <li>zasad bezpieczeństwa i higieny pracy podczas akcji,</li>
    <li>podstawowych czynności w działaniach przeciwpowodziowych,</li>
    <li>pracy w radiowej sieci UKF Państwowej Straży Pożarnej,</li>
    <li>wydawania poleceń i sygnałów uczestnikom ruchu drogowego.</li>
</ul>

<h3>Kto może wziąć udział?</h3>
<ul>
    <li>strażacy OSP, którzy ukończyli <strong>18 lat</strong>,</li>
    <li>członkowie OSP (m.in. Młodzieżowej Drużyny Pożarniczej) w wieku <strong>16–18 lat</strong> – teoria i praktyka z ograniczeniami, egzamin po ukończeniu 18 lat; osoby niepełnoletnie potrzebują oświadczenia rodzica/opiekuna,</li>
    <li>osoby z aktualnym zaświadczeniem lekarskim o braku przeciwwskazań do udziału w szkoleniu.</li>
</ul>

<h3>Najważniejsze informacje</h3>
<ul>
    <li><strong>Termin szkolenia:</strong> 29.01.2027 – 14.03.2027, forma stacjonarna,</li>
    <li><strong>Rozpoczęcie:</strong> 29 stycznia 2027 r. o godz. 16:00, budynek Komendy Powiatowej PSP w Złotoryi, ul. Legnicka 49 (spotkanie organizacyjne i instruktaż BHP – obecność obowiązkowa),</li>
    <li><strong>Zgłoszenia:</strong> do <strong>5 stycznia 2027 r.</strong> – kandydatów kieruje jednostka OSP, dlatego <strong>skontaktuj się z nami najpóźniej do 4 stycznia</strong>, abyśmy zdążyli przygotować kartę skierowania i oświadczenia,</li>
    <li>na szkoleniu obowiązuje umundurowanie koszarowe oraz bojowe z wyposażeniem osobistym – pomożemy je skompletować.</li>
</ul>

<h3>Jak dołączyć?</h3>
<p>Nie musisz mieć doświadczenia – wystarczą chęci, odpowiedzialność i gotowość do nauki. Jeśli nie jesteś jeszcze członkiem OSP Świerzawa, pomożemy Ci przejść przez formalności i przygotować się do kursu.</p>
<p>Zadzwoń: <strong><a href="tel:757135338" class="justLink">75 713 53 38</a></strong>, napisz: <strong><a href="mailto:biuro@osp-swierzawa.pl" class="justLink">biuro@osp-swierzawa.pl</a></strong>, odezwij się na naszym <a href="https://www.facebook.com/ospswierzawa" class="justLink" target="_blank" rel="noopener">Facebooku</a> lub po prostu odwiedź remizę.</p>

<p><strong>Dołącz do nas – razem jesteśmy tam, gdzie potrzebna jest pomoc!</strong></p>
HTML;

        DB::table('aktualnosci')->insert([
            'tytul' => 'Dołącz do OSP Świerzawa – zostań strażakiem ratownikiem!',
            'url' => self::URL,
            'poprzedni_url' => '',
            'tresc' => $tresc,
            'zdjecie' => '/upload/wgrane/nabor-ratownikow-osp-2027.jpg',
            'kategoria' => 'Kampanie',
            'autor' => 1,
            'zalaczniki' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('aktualnosci')->where('url', self::URL)->delete();
    }
};
