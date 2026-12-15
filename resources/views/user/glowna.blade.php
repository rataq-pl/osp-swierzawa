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
        <div class="osp-sekcja-stopka">
            <a class="osp-btn osp-btn-outline" href="/kampanie">Zobacz kampanie społeczne <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section>
    <div class="gap">
        <div class="container">
            <div class="osp-sekcja-tl">
                <span class="osp-etykieta">Kampanie społeczne</span>
                <h2>Włącz myślenie</h2>
                <p>Porady i akcje, dzięki którym łatwiej uniknąć zagrożeń w domu i na drodze.</p>
            </div>
            <div class="camp-wrp">
                <div class="camp-car owl-carousel">
                    @foreach ($kampanie as $q)
                    <div class="camp-bx">
                        <div class="camp-thmb">
                            <a href="/b/{{$q->url}}" title="{{$q->tytul}}" itemprop="url"><img src="{{\App\Support\Miniatura::url($q->zdjecie, 700)}}" alt="{{$q->tytul}} - OSP Świerzawa" itemprop="image" loading="lazy" decoding="async" width="350" height="250"></a>
                            <div class="camp-inf">
                                <h5 itemprop="headline"><a href="/b/{{$q->url}}" title="{{$q->tytul}}" itemprop="url">{{$q->tytul}}</a></h5>
                            </div>
                        </div>
                        <div class="camp-btn">
                            <a class="theme-btn brd-rd5" href="/b/{{$q->url}}" title="{{$q->tytul}}" itemprop="url">Czytaj więcej</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="gap theme-bg-layer opc9 hlf-parallax osp-wideo">
        @if (!empty($ostatnieWideo->miniatura))
            <div class="fixed-bg" style="background-image: url({{\App\Support\Miniatura::url($ostatnieWideo->miniatura, 1200)}});"></div>
        @elseif ($ostatnieWideo && ($plakat = \App\Support\Miniatura::plakatWideo($ostatnieWideo->url_video)))
            <div class="fixed-bg" style="background-image: url({{$plakat}});"></div>
        @elseif ($ostatnieWideo)
            <div class="fixed-bg vdo-sec-bg">
                <video src="{{$ostatnieWideo->url_video}}#t=1" preload="none" muted playsinline disablepictureinpicture tabindex="-1" aria-hidden="true"></video>
            </div>
        @endif
        <div class="sec-tl text-center">
            <span>Nagrania od mieszkańców i nie tylko</span>
            <h2 itemprop="headline">Wideo, które od Was otrzymujemy</h2>
        </div>
        <div class="vdo-sec-wrp">
            <div class="vdo-car owl-carousel">
                @foreach ($filmy as $film)
                <div class="vdo-bx">
                    <div class="vdo-thmb">
                        @if (!empty($film->miniatura))
                            <img src="{{\App\Support\Miniatura::url($film->miniatura, 400)}}" alt="{{$film->tytul}}" itemprop="image" loading="lazy" decoding="async" width="300" height="200">
                        @elseif ($plakat = \App\Support\Miniatura::plakatWideo($film->url_video))
                            <img src="{{$plakat}}" alt="{{$film->tytul}}" itemprop="image" loading="lazy" decoding="async" width="300" height="200">
                        @else
                            <video src="{{$film->url_video}}#t=1" preload="none" muted playsinline disablepictureinpicture tabindex="-1" aria-hidden="true"></video>
                        @endif
                    </div>
                    <a href="{{$film->url_video}}" data-fancybox="gallery" title="{{$film->tytul}}" itemprop="url"><i class="flaticon-play-button"></i></a>
                    <h3>{{$film->tytul}}</h3>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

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

<section>
    <div class="gap black-layer opc8">
        <div class="fixed-bg" style="background-image: url(/assets/images/para-new.png);"></div>
        <div class="container">
            <div class="shrt-fcts-wrp">
                <div class="row">
                    <div class="col-md-5 col-sm-12 col-lg-5">
                        <img class="facts-mockup animated bounce" src="/assets/images/fact-mockup.png" alt="mockup-image" loading="lazy" width="400" height="350">
                    </div>
                    <div class="col-md-6 col-sm-12 col-lg-6">
                        <div class="fcts-wrp">
                            <div class="osp-sekcja-tl osp-lewo" style="margin-bottom:18px">
                                <span class="osp-etykieta">W liczbach</span>
                                <h2 style="color:#fff">Nasze statystyki</h2>
                            </div>
                            <p itemprop="description" style="color:rgba(255,255,255,.78)">Nasze działania to nie tylko pożary, ale także powodzie czy podtopienia. Zaliczają się do nich również wypadki, zabezpieczanie miejsc zdarzeń i wiele innych.</p>
                            @if (count($statystyki['lista']))
                            <ul class="stat-grid">
                                @foreach ($statystyki['lista'] as $q)
                                <li class="stat-bx">
                                    <span class="counter">{{$q['iloscDzialan']}}</span>
                                    <h6 itemprop="headline">{{$q['kategoria']}}</h6>
                                </li>
                                @endforeach
                            </ul>
                            <p class="stat-zrodlo">{{ $statystyki['podpis'] }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-12 col-lg-1"></div>
                </div>
            </div>
        </div>
    </div>
</section>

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

<style>
    /* Włącz myślenie - slider */
    .camp-car .owl-stage{display:flex;}
    .camp-car .owl-item{display:flex;}
    .camp-car .camp-bx{display:flex;flex-direction:column;float:none;}
    .camp-car .camp-thmb{float:none;aspect-ratio:7/5;}
    .camp-car .camp-thmb > a,
    .camp-car .camp-thmb img{display:block;width:100%;height:100%;object-fit:cover;}
    .camp-car .camp-inf h5{line-height:1.35;}
    .camp-car .camp-inf h5 a{color:#fff;}
    .camp-btn{margin-top:18px;text-align:center;}
    .camp-btn .theme-btn{padding:10px 30px;}
    .camp-car .owl-dots{text-align:center;margin-top:25px;}
    .camp-car .owl-dot{display:inline-block;}
    .camp-car .owl-dot span{display:block;width:12px;height:12px;margin:0 5px;border-radius:50%;background:#ccc;transition:all .2s;}
    .camp-car .owl-dot.active span{background:#f01313;width:28px;border-radius:6px;}

    /* Wideo - miniatury z filmu */
    .vdo-sec-bg{overflow:hidden;background:#111;}
    .vdo-sec-bg video{display:block;width:100%;height:100%;object-fit:cover;pointer-events:none;}
    .vdo-thmb{position:relative;aspect-ratio:16/10;background:#111;overflow:hidden;}
    .vdo-thmb img,
    .vdo-thmb video{display:block;width:100%;height:100%;object-fit:cover;pointer-events:none;}
    .vdo-bx > a{z-index:2;}
    .vdo-bx:before{z-index:1;opacity:.35;}
    .vdo-bx > h3{position:absolute;left:0;right:0;bottom:0;z-index:2;margin:0;padding:12px 15px;font-size:16px;color:#fff;background:linear-gradient(to top, rgba(0,0,0,.75), rgba(0,0,0,0));}

    /* Nasze statystyki */
    .stat-grid{display:grid;grid-template-columns:repeat(auto-fit, minmax(140px, 1fr));gap:15px;padding:0;margin:30px 0 0;list-style:none;}
    .stat-zrodlo{margin:15px 0 0;font-size:13px;color:rgba(255,255,255,.7);}
    .stat-bx{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:25px 10px;border:1px solid rgba(255,255,255,.25);border-radius:10px;background:rgba(255,255,255,.06);}
    .stat-bx .counter{font-family:montserrat;font-weight:700;font-size:44px;line-height:1;color:#fff;position:relative;padding-bottom:12px;}
    .stat-bx .counter:after{content:"";position:absolute;left:50%;bottom:0;width:25px;height:3px;margin-left:-12.5px;background:#f01313;}
    .stat-bx h6{margin:14px 0 0;font-size:14px;font-weight:700;line-height:1.3;color:#fff;}
    @media (max-width: 575px){
        .stat-grid{grid-template-columns:1fr 1fr;}
    }

    /* Moduł nauki */
    .tem-sec .row > [class*="col-"]{display:flex;}
    .tem-sec .tm-bx{display:flex;flex-direction:column;float:none;}
    .tem-sec .tm-thmb{float:none;aspect-ratio:3/2;}
    .tem-sec .tm-thmb > a,
    .tem-sec .tm-thmb img{display:block;width:100%;height:100%;object-fit:cover;}
    .nauka-inf{display:flex;flex-direction:column;align-items:center;flex:1;margin-left:auto;margin-right:auto;padding-top:20px;}
    .nauka-inf h5{margin-bottom:10px;}
    .nauka-inf p{margin-bottom:20px;}
    .nauka-inf .theme-btn{margin-top:auto;}
</style>
<script>
    $(function () {
        if (!$.fn.owlCarousel) return;
        $('.camp-car').owlCarousel({
            loop: $('.camp-car .camp-bx').length > 3,
            margin: 30,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            smartSpeed: 700,
            responsive: {
                0: {items: 1},
                576: {items: 2},
                992: {items: 3}
            }
        });
    });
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
