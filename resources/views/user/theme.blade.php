<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    @php
        $opisStrony = $opisStrony ?? 'Ochotnicza Straż Pożarna w Świerzawie – aktualności z działań ratowniczych, informacje o jednostce, kampanie społeczne i kontakt.';
        $ogObraz = $ogObraz ?? \App\Http\Controllers\Glowna::ogObraz();
    @endphp
    <meta name="description" content="{{ $opisStrony }}" />
    <meta name="theme-color" content="#15191d">
    <meta name="keywords" content="" />
    <title>{{$tytul}}</title>
    <meta property="og:type" content="{{ request()->is('b/*') ? 'article' : 'website' }}" />
    <meta property="og:site_name" content="OSP Świerzawa" />
    <meta property="og:locale" content="pl_PL" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{$tytul}}" />
    <meta property="og:description" content="{{ $opisStrony }}" />
    <meta property="og:image" content="{{ $ogObraz }}" />
    @if (!empty($ogObrazWymiary))
    <meta property="og:image:width" content="{{ $ogObrazWymiary[0] }}" />
    <meta property="og:image:height" content="{{ $ogObrazWymiary[1] }}" />
    @endif
    @if (!empty($ogObrazAlt))
    <meta property="og:image:alt" content="{{ $ogObrazAlt }}" />
    @endif
    <meta name="twitter:card" content="summary_large_image" />

    <link rel="stylesheet" href="/assets/css/icons.min.css">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <link rel="stylesheet" href="/assets/css/featherlight.css">
    <link rel="stylesheet" href="/assets/css/featherlight.gallery.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="shortcut icon" type="image/png" href="/assets/images/favicon-64.png"/>
    <link rel="stylesheet" href="/assets/css/colors/color.css" title="color" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anton&display=swap">
    <link rel="stylesheet" href="/assets/css/osp-pro.css?v={{ filemtime(public_path('assets/css/osp-pro.css')) }}">
    @stack('style')

    <script src="/assets/js/jquery.min.js"></script>
    <script src="/js/heic.js?v={{ filemtime(public_path('js/heic.js')) }}"></script>

    {{-- reCAPTCHA (~400 KB JS) tylko tam, gdzie jest formularz --}}
    @if (request()->is('kontakt') || request()->is('b/'.\App\Http\Controllers\Zgloszenia::WPIS))
    {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::initJs() !!}
    @endif
</head>
<style>
    #zamknijOkno{
        padding: 5px 8px !important;
        background-color: #f01313;
        color: #fff;
        cursor: pointer;
        position: absolute;
        top: 10px;
        right: 15px;
    }
    #zamknijOkno:hover{
        opacity: 0.6;
    }
    a.wspierajModal{
        cursor: pointer;
    }
    a.wspierajModal:hover{
        color: #f01313;
    }
    li.blocks-gallery-item {
        display: block;
        width: 20%;
        float: left;
    }
    .percent_{
        width: 150px;
        display: flex;
        position: fixed;
        bottom: 2%;
        left: -1px;
        padding: 15px;
        border: solid 1px lightgrey;
        box-shadow: 15px 15px 50px lightgrey;
        transition: all 1s;
        z-index:99999;
        background:#fff;
    }
    .percent_:hover{
        width:10%;
        padding:17px;
    }
    .fanimani_{
        width: 150px;
        display: flex;
        position: fixed;
        bottom:2%;
        left:160px;
        padding: 15px;
        transition: all .5s ease;
        z-index:99999;
    }
    .fanimani_:hover{
        width:10%;
        padding:17px;
    }
    .featured-cap{
        max-width: min(700px, calc(100% - 32px));
        padding: 30px 40px;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 25px;
    }
    .featured-cap > h2{
        font-size: clamp(22px, 4.2vw, 52px);
        line-height: 1.2;
        overflow-wrap: break-word;
        hyphens: auto;
    }
    .featured-cap > h2 + .btns-grp{
        margin-top: 20px;
    }
    @media (max-width: 767px){
        .featured-cap{
            padding: 20px;
        }
    }
    .harnas-tlo{
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: rgba(0, 0, 0, 0.75);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .harnas-okno{
        position: relative;
        width: 100%;
        max-width: 480px;
        max-height: 100%;
        overflow-y: auto;
        background: #0d1630;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }
    .harnas-okno img{
        display: block;
        width: 100%;
        height: auto;
    }
    .harnas-zamknij{
        position: absolute;
        top: 8px;
        right: 8px;
        width: 36px;
        height: 36px;
        line-height: 34px;
        text-align: center;
        font-size: 28px;
        color: #fff !important;
        background: #f01313;
        cursor: pointer;
        z-index: 2;
    }
    .harnas-zamknij:hover{
        opacity: 0.7;
    }
    .harnas-dol{
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        color: #fff;
    }
    .harnas-modal-dane{
        font-size: 15px;
        line-height: 1.4;
    }
    .harnas-modal-dane b{
        color: #fdd23a;
        font-size: 18px;
    }
    .harnas-btn{
        flex-shrink: 0;
        display: block;
        padding: 10px 20px;
        background: #e3312d;
        color: #fff !important;
        font-family: 'Anton', sans-serif;
        font-size: 18px;
        letter-spacing: 1px;
        text-align: center;
        text-transform: uppercase;
        transition: all .3s ease;
    }
    .harnas-btn:hover{
        background: #fdd23a;
        color: #0d1630 !important;
    }
    .harnas-licznik{
        position: fixed;
        left: 16px;
        bottom: 2%;
        z-index: 99999;
        width: 210px;
        padding: 14px;
        background: linear-gradient(160deg, #0a0f24 0%, #16224a 100%);
        border-bottom: 4px solid #e3312d;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        color: #fff;
        text-align: center;
    }
    .harnas-tag{
        display: inline-block;
        padding: 2px 8px;
        background: #e3312d;
        font-family: 'Anton', sans-serif;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .harnas-licznik-tytul{
        margin: 6px 0 8px;
        font-family: 'Anton', sans-serif;
        font-size: 24px;
        line-height: 1.1;
        text-transform: uppercase;
    }
    .harnas-licznik-tytul span{
        color: #fdd23a;
    }
    .harnas-licznik-dane{
        display: flex;
        gap: 8px;
        margin-bottom: 10px;
    }
    .harnas-licznik-dane div{
        flex: 1;
        padding: 6px 4px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 6px;
    }
    .harnas-licznik-dane b{
        display: block;
        color: #fdd23a;
        font-family: 'Anton', sans-serif;
        font-size: 26px;
        font-weight: normal;
        line-height: 1.1;
    }
    .harnas-licznik-dane small{
        font-size: 11px;
        color: #b9c3e0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .harnas-awans{
        display: none;
        margin: 6px 0 10px;
        padding: 6px 8px;
        font-size: 13px;
        line-height: 1.35;
        color: #fff;
        background: rgba(240, 19, 19, 0.85);
        border-radius: 6px;
    }
    .harnas-awans b{
        color: #fdd23a;
    }
    .harnas-modal-dane .harnas-awans{
        margin: 8px 0 4px;
        font-size: 14px;
    }
    .harnas-modal-dane .harnas-awans b{
        font-size: inherit;
    }
    .harnas-licznik-info{
        margin-top: 6px;
        font-size: 11px;
        color: #b9c3e0;
    }
    .harnas-sync{
        margin-top: 4px;
        font-size: 10px;
        color: #8592b8;
    }
    .harnas-sync span{
        white-space: nowrap;
    }
    .harnas-sync:empty{
        display: none;
    }
    @media (max-width: 767px){
        /* na telefonie kompaktowy pasek na dole ekranu */
        .harnas-licznik{
            left: 16px;
            right: 16px;
            bottom: 2%;
            width: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            text-align: left;
        }
        .harnas-tag, .harnas-licznik-info{
            display: none;
        }
        .harnas-licznik-tytul{
            margin: 0;
            font-size: 15px;
            line-height: 1.05;
        }
        .harnas-licznik-tytul span{
            display: block;
        }
        .harnas-licznik-dane{
            margin: 0;
            gap: 6px;
        }
        .harnas-licznik-dane div{
            padding: 2px 6px;
            text-align: center;
        }
        .harnas-licznik-dane b{
            font-size: 18px;
        }
        .harnas-licznik-dane small{
            font-size: 9px;
            letter-spacing: 0;
        }
        .harnas-licznik .harnas-sync{
            position: absolute;
            right: 0;
            bottom: 100%;
            margin: 0;
            padding: 2px 8px;
            background: #0a0f24;
            font-size: 9px;
        }
        .grecaptcha-badge{
            visibility: hidden !important;
        }
        .harnas-licznik .harnas-btn{
            margin-left: auto;
            padding: 8px 10px;
            font-size: 14px;
            white-space: nowrap;
        }
    }
</style>
<body itemscope>
    @include('user.partials.cookies')

    <div class="preloader" style="z-index:99999;">
        <div class="loader-inner ball-scale-multiple">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <script>
        // Preloader znika po zbudowaniu strony (DOMContentLoaded), a nie dopiero po pobraniu wszystkich zdjęć i filmów
        $(function(){ $('.preloader').fadeOut(200); });
    </script>

    <main>
        <header class="stick">
            <div class="tb-br">
                <div class="container">
                    <div class="scl1">
                        <a href="https://www.facebook.com/ospswierzawa" title="Facebook" itemprop="url" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/osp_swierzawa/" title="Instagram" itemprop="url" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@jagoda2883" title="TikTok" itemprop="url" target="_blank" rel="noopener"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                    <ul class="tp-lst">
                        <li class="osp-tb-alarm"><i class="fas fa-triangle-exclamation theme-clr"></i>Numer alarmowy: <b>112</b></li>
                        <li><i class="fas fa-envelope theme-clr"></i><a href="mailto:biuro@osp-swierzawa.pl" itemprop="url">biuro@osp-swierzawa.pl</a></li>
                        <li class="osp-tb-wspieraj"><a href="/wsparcie" data-wsparcie itemprop="url"><i class="fas fa-hand-holding-heart"></i>Wspieraj nas</a></li>
                    </ul>
                </div>
            </div>
            <div class="lg-mnu-sec sticky">
                <div class="container">
                    <div class="logo"><a href="/" title="Logo" itemprop="url"><img src="/assets/images/logo.png" alt="OSP Swierzawa logo" itemprop="image"></a></div>
                    <nav>
                        <div>
                            <ul>
                                <li class="menu-item-has-children"><a class="brd-rd3" href="#" title="" itemprop="url">O nas <i class="fas fa-angle-down"></i></a>
                                    <ul>
                                        <li><a href="/dzialania-ratownicze" title="" itemprop="url">Aktualności</a></li>
                                        <li><a href="/kampanie" title="" itemprop="url">Kampanie</a></li>
                                        <li><a href="/historia" title="" itemprop="url">Historia</a></li>
                                        <li><a href="/zarzad" title="" itemprop="url">Zarząd</a></li>
                                        <li><a href="/wyposazenie" title="" itemprop="url">Wyposażenie</a></li>
                                        <li><a href="/statut" title="" itemprop="url">Statut</a></li>
                                    </ul>
                                </li>
                                <li><a href="/dzialania-ratownicze" title="" itemprop="url">Aktualności</a></li>
                                <li><a href="/MDP" title="" itemprop="url">MDP</a></li>
                                <li><a href="/dokumenty" title="" itemprop="url">Dokumenty</a></li>
                                <li><a href="/kontakt" title="" itemprop="url">Kontakt</a></li>
                                <li class="menu-item-has-children"><a href="#" title="" itemprop="url">Warte uwagi <i class="fas fa-angle-down"></i></a>
                                    <ul>
                                        <li><a href="/jakosc-powietrza" title="" itemprop="url">Jakość powietrza</a></li>
                                        <li><a href="/konkurs" title="" itemprop="url">Sprawdziany wiedzy</a></li>
                                        <li><a href="/harmonogram-zebran-2026" title="" itemprop="url">Harmonogram zebrań 2026</a></li>
                                    </ul>
                                </li>
                                <li><a href="/wsparcie" class="wsparcie bg-danger text-white" title="" itemprop="url">Wsparcie</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </header>

        <div class="rspn-hdr">
            <div class="rspn-mdbr">
                <ul class="rspn-scil">
                    <li><a href="https://www.instagram.com/osp_swierzawa/" title="Instagram" itemprop="url" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="https://www.facebook.com/ospswierzawa" title="Facebook" itemprop="url" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a></li>
                </ul>
            </div>
            <div class="lg-mn">
                <div class="logo"><a href="/" title="Logo" itemprop="url"><img src="/assets/images/logo2.png" alt="OSP Swierzawa logo" itemprop="image"></a></div>
                <div class="rspn-cnt">
                    <span><i class="fas fa-envelope theme-clr"></i><a href="mailto:biuro@osp-swierzawa.pl" title="" itemprop="url">biuro@osp-swierzawa.pl</a></span>
                    <span><i class="fas fa-triangle-exclamation theme-clr"></i>Alarm: <b>112</b></span>
                </div>
                <span class="rspn-mnu-btn brd-rd5"><i class="fa fa-list-ul"></i></span>
            </div>
            <div class="rsnp-mnu">
                <span class="rspn-mnu-cls"><i class="fa fa-times"></i></span>
                <ul style="height: 100% !important;">
                    <li class="menu-item-has-children"><a class="brd-rd3" href="#" title="" itemprop="url">O nas <i class="fas fa-angle-down"></i></a>
                        <ul>
                            <li><a href="/historia" title="" itemprop="url">Historia</a></li>
                            <li><a href="/zarzad" title="" itemprop="url">Zarząd</a></li>
                            <li><a href="/wyposazenie" title="" itemprop="url">Wyposażenie</a></li>
                            <li><a href="/statut" title="" itemprop="url">Statut</a></li>
                        </ul>
                    </li>
                    <li><a href="/kampanie" title="" itemprop="url">Kampanie</a></li>
                    <li><a href="/MDP" title="" itemprop="url">MDP</a></li>
                    <li><a href="/dzialania-ratownicze" title="" itemprop="url">Aktualności</a></li>
                    <li><a href="/dokumenty" title="" itemprop="url">Dokumenty</a></li>
                    <li><a href="/kontakt" title="" itemprop="url">Kontakt</a></li>
                    <li class="menu-item-has-children"><a href="#" title="" itemprop="url">Warte uwagi <i class="fas fa-angle-down"></i></a>
                        <ul>
                            <li><a href="/jakosc-powietrza" title="" itemprop="url">Jakość powietrza</a></li>
                            <li><a href="/konkurs" title="" itemprop="url">Sprawdziany wiedzy</a></li>
                            <li><a href="/harmonogram-zebran-2026" title="" itemprop="url">Harmonogram zebrań 2026</a></li>
                        </ul>
                    </li>
                    <li><a href="/wsparcie" class="wsparcie bg-danger text-white" title="" itemprop="url">Wsparcie</a></li>
                </ul>
            </div>
        </div>

        @yield('tresci')

        @php
            $testyStopka = DB::table('testy')->select('tytul', 'url', 'zdjecie', 'opis')->orderByDesc('id')->limit(2)->get();
        @endphp
        <footer class="osp-stopka">
            <div class="container">
                <div class="osp-stopka-siatka">
                    <div>
                        <div class="osp-stopka-logo">
                            <img src="/assets/images/logo.png" alt="" loading="lazy" width="58" height="58">
                            <div><strong>OSP Świerzawa</strong><span>Ochotnicza Straż Pożarna</span></div>
                        </div>
                        <p>Jednostka w strukturach Krajowego Systemu Ratowniczo-Gaśniczego. Gasimy pożary, ratujemy na drogach i pomagamy mieszkańcom gminy Świerzawa.</p>
                        <span class="osp-alarm-112"><i class="fas fa-triangle-exclamation"></i>W nagłym wypadku dzwoń <b>112</b></span>
                    </div>
                    <div>
                        <h5>Na skróty</h5>
                        <ul>
                            <li><a href="/dzialania-ratownicze">Aktualności</a></li>
                            <li><a href="/historia">Historia</a></li>
                            <li><a href="/zarzad">Zarząd</a></li>
                            <li><a href="/wyposazenie">Wyposażenie</a></li>
                            <li><a href="/statut">Statut</a></li>
                            <li><a href="/dokumenty">Dokumenty</a></li>
                            <li><a href="/polityka-prywatnosci">Polityka prywatności</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5>Kontakt</h5>
                        <ul class="osp-kontakt-lista">
                            <li><i class="fas fa-location-dot"></i><span>ul. Złotoryjska 23A<br>59-540 Świerzawa</span></li>
                            <li><i class="fas fa-envelope"></i><a href="mailto:biuro@osp-swierzawa.pl">biuro@osp-swierzawa.pl</a></li>
                        </ul>
                        <div class="osp-social" style="margin-top:18px">
                            <a href="https://www.facebook.com/ospswierzawa" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/osp_swierzawa/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@jagoda2883" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                        </div>
                    </div>
                    <div>
                        <h5>Sprawdź swoją wiedzę</h5>
                        <ul class="osp-stopka-testy">
                            @foreach ($testyStopka as $t)
                                <li><a href="/konkurs/{{ $t->url }}"><img src="{{ \App\Support\Miniatura::url($t->zdjecie, 400) }}" alt="" loading="lazy" decoding="async"><span><strong>{{ $t->tytul }}</strong><small>{{ \Illuminate\Support\Str::limit($t->opis, 70) }}</small></span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="osp-stopka-dol">
                <div class="container">
                    <span>&copy; {{ date('Y') }} Ochotnicza Straż Pożarna w Świerzawie</span>
                    <a href="https://rataq.pl" target="_blank" rel="noopener">Realizacja: RATAQ.PL</a>
                </div>
            </div>
        </footer>

    </main>

    {{-- Ikonki 1,5% i Fanimani - wyłączone na czas głosowania osp-harnas.pl
    <a href="/b/wsparcie-osp-swierzawa-twoj-gest-moze-uratowac-zycie" target="_blank" rel="noopener" class="percent_">
        <img src="/1-5_procent_podatku.jpg" alt="Przekaz 1,5%" loading="lazy">
    </a>

    <a href="https://osp-swierzawa.pl/b/wspieraj-osp-swierzawa-robiac-zakupy-online-program-fanimani-pl" target="_blank" rel="noopener" class="fanimani_">
        <img src="/fanimani.png" alt="Fanimani - wspieraj OSP Swierzawa" loading="lazy">
    </a>
    --}}

    @if (now('Europe/Warsaw')->lte(\Carbon\Carbon::parse('2027-01-04 23:59:59', 'Europe/Warsaw')) && !request()->is('b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem'))
    <style>
        #naborModal{position:fixed;inset:0;z-index:99998;display:none;align-items:center;justify-content:center;padding:15px;background:rgba(0,0,0,.65);}
        #naborModal.otwarty{display:flex;}
        #naborModal .nabor-okno{position:relative;background:#fff;max-width:640px;width:100%;max-height:92vh;overflow-y:auto;border-radius:6px;box-shadow:0 10px 40px rgba(0,0,0,.4);}
        #naborModal .nabor-okno img{display:block;width:100%;height:auto;}
        #naborModal .nabor-tresc{padding:22px 26px 26px;text-align:center;}
        #naborModal .nabor-tresc h3{margin:0 0 10px;font-size:24px;line-height:1.25;}
        #naborModal .nabor-tresc p{margin:0 0 8px;font-size:15px;line-height:1.5;color:#333;}
        #naborModal .nabor-termin{display:inline-block;margin:6px 0 16px;padding:6px 12px;background:#c1121f;color:#fff;font-weight:700;border-radius:4px;font-size:14px;}
        #naborModal .nabor-przyciski a{display:inline-block;margin:4px;}
        #naborModal .nabor-zamknij{position:absolute;top:8px;right:10px;width:36px;height:36px;border:0;border-radius:50%;background:rgba(0,0,0,.6);color:#fff;font-size:22px;line-height:36px;cursor:pointer;}
        @media (max-width:576px){#naborModal .nabor-tresc{padding:16px;} #naborModal .nabor-tresc h3{font-size:20px;}}
    </style>
    <div id="naborModal" role="dialog" aria-modal="true" aria-labelledby="naborModalTytul">
        <div class="nabor-okno">
            <button type="button" class="nabor-zamknij" aria-label="Zamknij">&times;</button>
            <a href="/b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem"><img src="/miniatury/1200/upload/wgrane/nabor-ratownikow-osp-2027.jpg.webp" alt="Strażacy ratownicy gaszą pożar budynku – dołącz do OSP Świerzawa" width="1536" height="1024" loading="lazy"></a>
            <div class="nabor-tresc">
                <h3 id="naborModalTytul">Zostań <span class="theme-clr">strażakiem ratownikiem</span> OSP Świerzawa!</h3>
                <p>Szkolenie podstawowe strażaka ratownika OSP: <strong>29.01 – 14.03.2027</strong> w KP PSP Złotoryja.</p>
                <p>Masz 18 lat (lub 16–18 lat w MDP) i chcesz pomagać? Odezwij się do nas – pomożemy w formalnościach.</p>
                <span class="nabor-termin">Zgłoś się już dziś!</span>
                <div class="nabor-przyciski">
                    <a href="/b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem#zgloszenie" class="btn btn-danger text-white">Wypełnij zgłoszenie</a>
                    <a href="/b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem" class="btn btn-outline-secondary">Szczegóły naboru</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function(){
            var KLUCZ = 'naborModal2027Zamkniety';
            var modal = document.getElementById('naborModal');
            try {
                var zamkniety = localStorage.getItem(KLUCZ);
                if (zamkniety && Date.now() - parseInt(zamkniety, 10) < 24 * 60 * 60 * 1000) return;
            } catch (e) {}
            function zamknij(){
                if (!modal.classList.contains('otwarty')) return;
                modal.classList.remove('otwarty');
                try { localStorage.setItem(KLUCZ, String(Date.now())); } catch (e) {}
            }
            modal.querySelector('.nabor-zamknij').addEventListener('click', zamknij);
            modal.addEventListener('click', function(e){ if (e.target === modal) zamknij(); });
            document.addEventListener('keydown', function(e){ if (e.key === 'Escape') zamknij(); });
            function pokaz(){ setTimeout(function(){ modal.classList.add('otwarty'); }, 1500); }
            // najpierw informacja o cookies (partials/cookies), nabór dopiero po jej akceptacji
            if (document.getElementById('ospCookies')) document.addEventListener('osp:cookies-zaakceptowane', pokaz, {once: true});
            else pokaz();
        })();
    </script>
    @endif

    @include('user.partials.wsparcieModal')
    <script>
        (function () {
            // Okno "Jak możesz nas wesprzeć" - otwierane z [data-wsparcie]
            var modal = document.getElementById('wsparcieModal');
            var poprzedni = null;
            function otworz(e) {
                e.preventDefault();
                poprzedni = document.activeElement;
                modal.hidden = false;
                document.documentElement.classList.add('osp-bez-przewijania');
                modal.querySelector('.osp-modal-zamknij').focus();
            }
            function zamknij() {
                modal.hidden = true;
                document.documentElement.classList.remove('osp-bez-przewijania');
                if (poprzedni) poprzedni.focus();
            }
            document.querySelectorAll('[data-wsparcie]').forEach(function (el) { el.addEventListener('click', otworz); });
            modal.addEventListener('click', function (e) { if (e.target === modal || e.target.closest('[data-zamknij]')) zamknij(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) zamknij(); });

            // Kopiowanie KRS, numeru konta itp.
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-kopiuj]');
                if (!btn) return;
                var tekst = btn.getAttribute('data-kopiuj');
                var gotowe = function () {
                    btn.classList.add('skopiowano');
                    btn.querySelector('span').textContent = 'Skopiowano';
                    setTimeout(function () { btn.classList.remove('skopiowano'); btn.querySelector('span').textContent = 'Kopiuj'; }, 2000);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(tekst).then(gotowe);
                } else {
                    var pole = document.createElement('textarea');
                    pole.value = tekst; document.body.appendChild(pole); pole.select();
                    try { document.execCommand('copy'); gotowe(); } catch (err) {}
                    pole.remove();
                }
            });
        })();
    </script>

    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/bootstrap-select.min.js"></script>
    <script src="/assets/js/downCount.js"></script>
    <script src="/assets/js/counterup.js"></script>
    <script src="/assets/js/owl.carousel.min.js"></script>
    <script src="/assets/js/perfect-scrollbar.min.js"></script>
    <script src="/assets/js/fancybox.min.js"></script>
    <script src="/assets/js/slick.min.js"></script>
    <script src="/assets/js/custom-scripts.js"></script>
    <script src="/js/rataqPLtesty.js"></script>
    <script src="/js/wpisy.js?v=2"></script>
    <script src="/js/harnas.js"></script>
    <script src="/assets/js/featherlight.js"></script>
    <script src="/assets/js/featherlight.gallery.js"></script>

    <script>
        // Lightbox: featherlight rozpoznaje zdjęcia po rozszerzeniu - dopisujemy .webp (miniatury), inaczej pokazuje plik jako tekst
        if ($.featherlight) {
            $.featherlight.contentFilters.image.regex = /(^blob:|\.(png|jpe?g|gif|tiff?|bmp|svg|webp)(\?\S*)?$)/i; // blob: - zdjęcia HEIC przekonwertowane w przeglądarce (js/heic.js)
        }
        function duzaWersja(src) {
            return (src || '').replace('/miniatury/400/', '/miniatury/1920/').replace('/miniatury/700/', '/miniatury/1920/').replace('/miniatury/1200/', '/miniatury/1920/');
        }
        // Treść wpisów/podstron: zdjęcia otwierają się w podglądzie, linki zewnętrzne w nowej karcie
        $('#trescWpisu a').each(function () {
            if (this.hostname && this.hostname !== location.hostname) {
                this.target = '_blank';
                this.rel = 'noopener';
            }
        });
        $('#trescWpisu img').css('cursor', 'zoom-in').on('click', function (e) {
            var link = $(this).closest('a');
            // obrazek-link do innej strony (np. baner) zostawiamy jako zwykły link
            if (link.length && !/(^blob:|\.(png|jpe?g|gif|webp)(\?\S*)?$)/i.test(link.attr('href') || '')) return;
            e.preventDefault();
            $.featherlight(duzaWersja(this.currentSrc || this.src), {type: 'image'});
        });

        // Przyklejana kolumna boczna: jeśli jest wyższa niż okno, ujemny "top" - najpierw przewinie się do swojego dołu, potem zostaje na miejscu
        document.querySelectorAll('.osp-przyklejony').forEach(function (kolumna) {
            function ustaw() {
                var top = Math.min(24, window.innerHeight - kolumna.offsetHeight - 24);
                kolumna.style.setProperty('--osp-top', top + 'px');
            }
            ustaw();
            window.addEventListener('resize', ustaw);
            if (window.ResizeObserver) new ResizeObserver(ustaw).observe(kolumna);
        });

        $('#close_popup').on('click', function() {
            $('#popup').remove();
        });
    </script>

    @stack('skrypty')
</body>
</html>
