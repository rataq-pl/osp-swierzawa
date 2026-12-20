@extends('user.theme')
@section('tresci')
<section class="osp-slider" id="sliderWpisow" aria-roledescription="karuzela" aria-label="Najnowsze wpisy">
    @foreach ($slider as $i => $q)
        @php $data = \App\Http\Controllers\Blog::data($q); @endphp
        <article class="osp-slajd{{ $i === 0 ? ' aktywny' : '' }}" data-ruch="{{ $i % 4 }}" aria-roledescription="slajd" aria-label="{{ $i + 1 }} z {{ count($slider) }}" @if($i > 0) aria-hidden="true" @endif>
            <div class="osp-slajd-tlo">
                <img src="{{ \App\Support\Miniatura::url($q->zdjecie, 1920) }}" alt="" decoding="async" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
            </div>
            <div class="osp-slajd-cien"></div>
            <div class="container osp-slajd-tresc">
                <div class="osp-slajd-meta">
                    <span class="osp-etykieta">{{ \App\Http\Controllers\Blog::nazwaKategorii($q->kategoria) }}</span>
                    @if ($data)<span class="osp-slajd-data"><i class="far fa-calendar"></i>{{ $data }}</span>@endif
                </div>
                <h2>{{ $q->tytul }}</h2>
                <p>{{ \App\Http\Controllers\Blog::zajawka($q->tresc, 22) }}</p>
                <div class="osp-hero-przyciski">
                    <a class="osp-btn osp-btn-red" href="/b/{{ $q->url }}" @if($i > 0) tabindex="-1" @endif>Czytaj więcej <i class="fas fa-arrow-right"></i></a>
                    <a class="osp-btn osp-btn-ghost" href="/dzialania-ratownicze" @if($i > 0) tabindex="-1" @endif>Wszystkie aktualności</a>
                </div>
            </div>
        </article>
    @endforeach

    @if (count($slider) > 1)
        <div class="osp-slider-nawigacja container">
            <div class="osp-slider-kropki" role="tablist" aria-label="Wybierz slajd">
                @foreach ($slider as $i => $q)
                    <button type="button" role="tab" class="{{ $i === 0 ? 'aktywna' : '' }}" aria-label="Slajd {{ $i + 1 }}: {{ $q->tytul }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"><span></span></button>
                @endforeach
            </div>
            <div class="osp-slider-strzalki">
                <button type="button" class="osp-slider-poprz" aria-label="Poprzedni slajd"><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="osp-slider-nast" aria-label="Następny slajd"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    @endif
</section>
<script>
    (function () {
        var slider = document.getElementById('sliderWpisow');
        var slajdy = slider.querySelectorAll('.osp-slajd');
        if (slajdy.length < 2) return;
        var kropki = slider.querySelectorAll('.osp-slider-kropki button');
        var CZAS = 7000;
        var biezacy = 0, timer = null, pauza = false;

        function pokaz(n) {
            n = (n + slajdy.length) % slajdy.length;
            if (n === biezacy) return;
            slajdy.forEach(function (s) { s.classList.remove('poprzedni'); });
            var stary = slajdy[biezacy], nowy = slajdy[n];
            stary.classList.remove('aktywny');
            stary.classList.add('poprzedni');          // dalej się animuje podczas przenikania
            stary.setAttribute('aria-hidden', 'true');
            nowy.classList.add('aktywny');
            nowy.removeAttribute('aria-hidden');
            stary.querySelectorAll('a').forEach(function (a) { a.setAttribute('tabindex', '-1'); });
            nowy.querySelectorAll('a').forEach(function (a) { a.removeAttribute('tabindex'); });
            kropki.forEach(function (k, i) { k.classList.toggle('aktywna', i === n); k.setAttribute('aria-selected', i === n ? 'true' : 'false'); });
            biezacy = n;
            start();
        }
        function start() {
            clearTimeout(timer);
            slider.style.setProperty('--osp-czas', CZAS + 'ms');
            if (!pauza) timer = setTimeout(function () { pokaz(biezacy + 1); }, CZAS);
        }
        kropki.forEach(function (k, i) { k.addEventListener('click', function () { pokaz(i); }); });
        slider.querySelector('.osp-slider-nast').addEventListener('click', function () { pokaz(biezacy + 1); });
        slider.querySelector('.osp-slider-poprz').addEventListener('click', function () { pokaz(biezacy - 1); });
        slider.addEventListener('mouseenter', function () { pauza = true; slider.classList.add('pauza'); clearTimeout(timer); });
        slider.addEventListener('mouseleave', function () { pauza = false; slider.classList.remove('pauza'); start(); });
        slider.addEventListener('focusin', function () { pauza = true; slider.classList.add('pauza'); clearTimeout(timer); });
        slider.addEventListener('focusout', function (e) { if (!slider.contains(e.relatedTarget) && !slider.matches(':hover')) { pauza = false; slider.classList.remove('pauza'); start(); } });
        document.addEventListener('visibilitychange', function () { if (document.hidden) clearTimeout(timer); else start(); });

        var x0 = null;
        slider.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, {passive: true});
        slider.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) pokaz(biezacy + (dx < 0 ? 1 : -1));
            x0 = null;
        });
        start();
    })();
</script>

<div class="osp-akcje">
    <div class="container">
        <div class="osp-akcje-siatka">
            <a class="osp-akcja osp-akcja-alarm" href="tel:112">
                <span class="osp-akcja-ikona"><i class="fas fa-phone-volume"></i></span>
                <span class="osp-akcja-txt"><strong>Alarm: 112</strong><small>Pożar, wypadek, zagrożenie życia</small></span>
            </a>
            <a class="osp-akcja" href="/dzialania-ratownicze">
                <span class="osp-akcja-ikona"><i class="fas fa-fire-flame-curved"></i></span>
                <span class="osp-akcja-txt"><strong>Działania ratownicze</strong><small>Relacje z naszych interwencji</small></span>
            </a>
            <a class="osp-akcja" href="/b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem">
                <span class="osp-akcja-ikona"><i class="fas fa-user-plus"></i></span>
                <span class="osp-akcja-txt"><strong>Dołącz do nas</strong><small>Zostań strażakiem ochotnikiem</small></span>
            </a>
            <a class="osp-akcja" href="/wsparcie" data-wsparcie>
                <span class="osp-akcja-ikona"><i class="fas fa-hand-holding-heart"></i></span>
                <span class="osp-akcja-txt"><strong>Wesprzyj jednostkę</strong><small>1,5% w PIT, przelew, FaniMani</small></span>
            </a>
        </div>
    </div>
</div>

<section class="osp-sekcja">
    <div class="container">
        <div class="osp-onas">
            <div>
                <div class="osp-sekcja-tl osp-lewo" style="margin-bottom:22px">
                    <span class="osp-etykieta">Bogu na chwałę, ludziom na ratunek</span>
                    <h2>Ochotnicza Straż Pożarna w&nbsp;Świerzawie</h2>
                </div>
                <p itemprop="description">Jesteśmy największą jednostką na terenie gminy i działamy w strukturach Krajowego Systemu Ratowniczo-Gaśniczego. Można zaryzykować stwierdzenie, że jesteśmy „małym posterunkiem PSP” na południu powiatu złotoryjskiego.</p>
                <p itemprop="description">Specyfika rejonu i spora odległość od JRG PSP w Złotoryi sprawiają, że z większością zdarzeń – przynajmniej w ich pierwszej fazie – radzimy sobie sami lub wspólnie z innymi jednostkami gminy.</p>
                <ul class="osp-onas-cechy">
                    <li><i class="fas fa-circle-check"></i>Jednostka KSRG</li>
                    <li><i class="fas fa-circle-check"></i>Pożary i ratownictwo techniczne</li>
                    <li><i class="fas fa-circle-check"></i>Kwalifikowana pierwsza pomoc</li>
                    <li><i class="fas fa-circle-check"></i>Młodzieżowa Drużyna Pożarnicza</li>
                </ul>
                <div class="osp-przyciski">
                    <a href="/historia" class="osp-btn osp-btn-red">Poznaj naszą historię</a>
                    <a href="/kontakt" class="osp-btn osp-btn-outline">Kontakt</a>
                </div>
            </div>
            <div class="osp-onas-foto">
                <img src="/assets/images/mainAll.jpg" alt="Wozy bojowe OSP Świerzawa przed remizą" itemprop="image" loading="lazy" width="640" height="420">
            </div>
        </div>
    </div>
</section>

<section class="osp-sekcja osp-szara">
    <div class="container">
        <div class="osp-sekcja-tl">
            <span class="osp-etykieta">Na nas możesz liczyć zawsze</span>
            <h2>Czy wiesz, że…?</h2>
        </div>
        @php
            $srvItems = [
                ['icon' => 'srv-icn1-1.png', 'title' => 'Zadania specjalne', 'desc' => 'Nasze działania bywają niebezpieczne, jednak odpowiedni sprzęt dba o nasze względne bezpieczeństwo.'],
                ['icon' => 'srv-icn1-2.png', 'title' => 'Sprzęt gaśniczy', 'desc' => 'Nieustannie dbamy o to, by nasz sprzęt był zawsze gotowy do działań. Dzięki temu możecie czuć się bezpiecznie.'],
                ['icon' => 'srv-icn1-3.png', 'title' => 'Pomoc przedmedyczna', 'desc' => 'Szkolimy się nie tylko z gaszenia pożarów, ale w wielu dziedzinach – także z pierwszej pomocy.'],
                ['icon' => 'srv-icn1-4.png', 'title' => 'Nie tak lekko', 'desc' => 'Pełne umundurowanie strażaka z aparatem ODO waży około 20 kg – a gdy nasiąknie wodą, jeszcze więcej.'],
                ['icon' => 'srv-icn1-5.png', 'title' => 'Jeśli nas widzisz', 'desc' => 'Masz obowiązek ustąpić pierwszeństwa pojazdom uprzywilejowanym. Rób to z głową i bezpiecznie.'],
                ['icon' => 'srv-icn1-6.png', 'title' => 'Nie zawsze gasimy', 'desc' => 'Nie każdy pożar gasi się od razu – w niektórych działaniach robi się to dopiero w końcowej fazie.'],
                ['icon' => 'srv-icn1-7.png', 'title' => 'Zwracamy uwagę', 'desc' => 'Sprzęt gaśniczy wymaga regularnych przeglądów. To narzędzie, które może uratować Twoje życie lub majątek.'],
                ['icon' => 'srv-icn1-8.png', 'title' => 'Zawsze na straży', 'desc' => 'Nie gniewaj się, gdy po akcji nie mamy ochoty rozmawiać. Często myślimy wtedy tylko o kąpieli i śnie.'],
            ];
        @endphp
        <div class="osp-fakty">
            @foreach($srvItems as $item)
            <div class="osp-fakt">
                <span class="osp-fakt-ikona"><img src="/assets/images/resources/{{$item['icon']}}" alt="" loading="lazy" width="30" height="30"></span>
                <h3>{{$item['title']}}</h3>
                <p>{{$item['desc']}}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="osp-sekcja">
    <div class="container">
        <div class="osp-naglowek-rzad">
            <div class="osp-sekcja-tl osp-lewo">
                <span class="osp-etykieta">Kampanie społeczne</span>
                <h2>Włącz myślenie</h2>
                <p>Porady i akcje, dzięki którym łatwiej uniknąć zagrożeń w domu i na drodze.</p>
            </div>
            <div class="osp-strzalki" data-karuzela="kampanie">
                <button type="button" data-kierunek="-1" aria-label="Poprzednie kampanie"><i class="fas fa-arrow-left"></i></button>
                <button type="button" data-kierunek="1" aria-label="Następne kampanie"><i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
        <div class="osp-karuzela" id="kampanie" tabindex="0" aria-label="Kampanie społeczne">
            @foreach ($kampanie as $q)
            <article class="osp-karta">
                <a href="/b/{{ $q->url }}" class="osp-karta-foto" aria-hidden="true" tabindex="-1">
                    <img src="{{ \App\Support\Miniatura::url($q->zdjecie, 700) }}" alt="" loading="lazy" decoding="async" width="700" height="438">
                    <span class="osp-plakietka">Kampania</span>
                </a>
                <div class="osp-karta-tresc">
                    <h3><a href="/b/{{ $q->url }}">{{ $q->tytul }}</a></h3>
                    <a href="/b/{{ $q->url }}" class="osp-wiecej" aria-label="Czytaj: {{ $q->tytul }}">Czytaj <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="osp-sekcja-stopka">
            <a class="osp-btn osp-btn-outline" href="/kampanie">Wszystkie kampanie społeczne <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

@if (count($filmy))
<section class="osp-sekcja osp-ciemna">
    <div class="container">
        <div class="osp-naglowek-rzad">
            <div class="osp-sekcja-tl osp-lewo">
                <span class="osp-etykieta">Nagrania od mieszkańców i nie tylko</span>
                <h2>Wideo, które od Was otrzymujemy</h2>
                <p>Masz nagranie z akcji lub ćwiczeń? Wyślij je na <a href="mailto:biuro@osp-swierzawa.pl">biuro@osp-swierzawa.pl</a>.</p>
            </div>
            <div class="osp-strzalki" data-karuzela="filmy">
                <button type="button" data-kierunek="-1" aria-label="Poprzednie nagrania"><i class="fas fa-arrow-left"></i></button>
                <button type="button" data-kierunek="1" aria-label="Następne nagrania"><i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
        <div class="osp-karuzela osp-karuzela-wideo" id="filmy" tabindex="0" aria-label="Nagrania wideo">
            @foreach ($filmy as $film)
            <a class="osp-film" href="{{ $film->url_video }}" data-fancybox="wideo" data-caption="{{ $film->tytul }}">
                <span class="osp-film-kadr">
                    @if (!empty($film->miniatura))
                        <img src="{{ \App\Support\Miniatura::url($film->miniatura, 700) }}" alt="" loading="lazy" decoding="async" width="640" height="360">
                    @elseif ($plakat = \App\Support\Miniatura::plakatWideo($film->url_video))
                        <img src="{{ $plakat }}" alt="" loading="lazy" decoding="async" width="640" height="360">
                    @else
                        <video src="{{ $film->url_video }}#t=1" preload="metadata" muted playsinline disablepictureinpicture tabindex="-1" aria-hidden="true"></video>
                    @endif
                    <span class="osp-film-play" aria-hidden="true"><i class="fas fa-play"></i></span>
                </span>
                <span class="osp-film-tytul">{{ $film->tytul }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="osp-sekcja">
    <div class="container">
        <div class="osp-sekcja-tl">
            <span class="osp-etykieta">Aktualności</span>
            <h2>Wydarzenia i działania</h2>
            <p>Najnowsze informacje z życia jednostki i relacje z akcji ratowniczych.</p>
        </div>
        <div class="osp-siatka">
            @foreach ($najnowsze as $wpis)
                <div>@include('user.partials.kartaWpisu', ['wpis' => $wpis])</div>
            @endforeach
        </div>
        <div class="osp-sekcja-stopka">
            <a class="osp-btn osp-btn-red" href="/dzialania-ratownicze">Wszystkie działania ratownicze <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

@if (count($statystyki['lista']))
@php $lacznie = $statystyki['lacznie'] ?? collect($statystyki['lista'])->sum('iloscDzialan'); @endphp
<section class="osp-sekcja osp-statystyki">
    <div class="osp-statystyki-tlo" aria-hidden="true"><img src="/assets/images/mainAll.jpg" alt="" loading="lazy" decoding="async"></div>
    <div class="container">
        <div class="osp-sekcja-tl">
            <span class="osp-etykieta">W liczbach</span>
            <h2>Nasze statystyki</h2>
            <p>Nie tylko pożary – także wypadki, podtopienia, zabezpieczanie miejsc zdarzeń i wiele innych.</p>
        </div>
        <ul class="osp-liczby" style="--kolumny: {{ count($statystyki['lista']) + 1 }}">
            <li class="osp-liczba osp-liczba-suma">
                <strong data-licznik="{{ $lacznie }}">{{ $lacznie }}</strong>
                <span>Wszystkie działania w {{ $statystyki['rok'] ?? date('Y') }} r.</span>
            </li>
            @foreach ($statystyki['lista'] as $q)
            <li class="osp-liczba">
                <strong data-licznik="{{ (int) $q['iloscDzialan'] }}">{{ $q['iloscDzialan'] }}</strong>
                <span>{{ $q['kategoria'] }}</span>
            </li>
            @endforeach
        </ul>
        <p class="osp-liczby-zrodlo">Dane z systemu OSPanel, aktualizowane co godzinę.</p>
    </div>
</section>
@endif

<section class="osp-sekcja osp-szara">
    <div class="container">
        <div class="osp-sekcja-tl">
            <span class="osp-etykieta">Moduł nauki</span>
            <h2>Sprawdź swoją wiedzę</h2>
            <p>Krótkie testy z pierwszej pomocy i wiedzy pożarniczej – dowiedz się, zanim będziesz musiał(a) działać.</p>
        </div>
        <div class="osp-siatka osp-siatka-testy">
            @foreach ($testy as $q)
            <article class="osp-karta">
                <a href="/konkurs/{{$q->url}}" class="osp-karta-foto" aria-hidden="true" tabindex="-1">
                    <img src="{{\App\Support\Miniatura::url($q->zdjecie, 700)}}" alt="" loading="lazy" decoding="async" width="700" height="438">
                    <span class="osp-plakietka">Test wiedzy</span>
                </a>
                <div class="osp-karta-tresc">
                    <h3><a href="/konkurs/{{$q->url}}">{{$q->tytul}}</a></h3>
                    <p>{{$q->opis}}</p>
                    <a href="/konkurs/{{$q->url}}" class="osp-wiecej">Rozpocznij test <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<script>
    // karuzele (kampanie, wideo): przewijanie natywne + strzałki co jedną kartę
    document.querySelectorAll('.osp-strzalki').forEach(function (strzalki) {
        var tor = document.getElementById(strzalki.dataset.karuzela);
        if (!tor) return;
        var przyciski = strzalki.querySelectorAll('button');
        function stan() {
            var max = tor.scrollWidth - tor.clientWidth - 2;
            przyciski[0].disabled = tor.scrollLeft <= 2;
            przyciski[1].disabled = tor.scrollLeft >= max;
            strzalki.hidden = max <= 0;
        }
        przyciski.forEach(function (b) {
            b.addEventListener('click', function () {
                var karta = tor.firstElementChild;
                var krok = karta ? karta.getBoundingClientRect().width + parseFloat(getComputedStyle(tor).columnGap || 0) : tor.clientWidth;
                tor.scrollBy({left: krok * Number(b.dataset.kierunek), behavior: 'smooth'});
            });
        });
        tor.addEventListener('scroll', stan, {passive: true});
        window.addEventListener('resize', stan);
        stan();
    });

    // statystyki: liczenie od zera, gdy sekcja pojawi się na ekranie
    (function () {
        var liczby = document.querySelectorAll('[data-licznik]');
        if (!liczby.length || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var obserwator = new IntersectionObserver(function (wpisy) {
            wpisy.forEach(function (w) {
                if (!w.isIntersecting) return;
                obserwator.unobserve(w.target);
                var el = w.target, cel = Number(el.dataset.licznik), t0 = null;
                function klatka(t) {
                    if (!t0) t0 = t;
                    var p = Math.min((t - t0) / 1400, 1);
                    el.textContent = Math.round(cel * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(klatka);
                }
                el.textContent = '0';
                requestAnimationFrame(klatka);
            });
        }, {threshold: .4});
        liczby.forEach(function (el) { obserwator.observe(el); });
    })();
</script>

{{-- Widget "Nasze OSP używa OSPanel.pl" - wyłączony na czas głosowania osp-harnas.pl
<script src="https://ospanel.pl/widget-partner.js"
  data-code="2TKPXTHV"
  data-style="1"
  data-placement="bottom-right"
  data-desktop="15"
  data-mobile="30"
  data-radius="12" async></script>
--}}
@endsection
