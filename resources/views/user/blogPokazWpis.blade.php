@extends('user.theme')

@section('tresci')

    @php

        $tresc = $q -> tresc;

        //czy jest iframe YT

        if(strpos($tresc, "[embedyt]") == false){

            //nie ma

        }else{

            $tresc2 = '';

            $tresc = explode('[embedyt]', $tresc);

            $cz1 = $tresc[0];

            $tresc = explode('[/embedyt]', $tresc[1]);

            $cz2 = $tresc[1];

            $link = $tresc[0];

            $link = '<a href="'.$link.'" target="_blank" class="theme-btn theme-bg">ZOBACZ FILM</a>';

            $tresc = $cz1.'<br />'.$link.'<br />'.$cz2;

        }

            $tresc = str_replace('<img', '<img loading="lazy" decoding="async"', \App\Support\Miniatura::wTresci($tresc, 1200));

    @endphp

    @php
        $data = \App\Http\Controllers\Blog::data($q);
        $autorNazwa = trim(($autor->imie ?? '').' '.($autor->nazwisko ?? ''));
        $kategoriaNazwa = \App\Http\Controllers\Blog::nazwaKategorii($q->kategoria);
        $listy = ['zdarzenia' => '/dzialania-ratownicze', 'kampanie' => '/kampanie', 'mdp' => '/MDP'];
        $listaUrl = $listy[mb_strtolower((string) $q->kategoria)] ?? '/dzialania-ratownicze';
        $meta = '<span><i class="far fa-folder-open"></i>'.e($kategoriaNazwa).'</span>'
            .($data ? '<span><i class="far fa-calendar"></i>'.e($data).'</span>' : '')
            .($autorNazwa ? '<span><i class="far fa-user"></i>'.e($autorNazwa).'</span>' : '');
        $adres = urlencode(url('/b/'.$q->url));
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => $q->tytul,
        'okruszki' => [[$kategoriaNazwa, $listaUrl], [\Illuminate\Support\Str::limit($q->tytul, 50), null]],
        'meta' => $meta,
        'foto' => \App\Support\Miniatura::url($q->zdjecie, 1920),
    ])

    <section class="osp-sekcja">
        <div class="container">
            <div class="osp-uklad">
                <article class="osp-artykul">
                    <figure class="osp-artykul-foto">
                        <img src="{{ \App\Support\Miniatura::url($q->zdjecie, 1200) }}" alt="{{ $q->tytul }} – OSP Świerzawa" itemprop="image" width="1200" height="750">
                    </figure>

                    @if (count($video) > 0)
                        <div class="osp-wideo-wpisu">
                            @foreach ($video as $v)
                                <video controls preload="metadata"><source src="{{ asset($v->url) }}" type="video/mp4"></video>
                            @endforeach
                        </div>
                    @endif

                    <div id="trescWpisu" class="osp-tresc">
                        {!! $tresc !!}
                    </div>

                    @if ($q->url === \App\Http\Controllers\Zgloszenia::WPIS)
                        @include('user.partials.formularzNaboru')
                        <script src="/js/nabor.js?v={{ filemtime(public_path('js/nabor.js')) }}" defer></script>
                    @endif

                    @if (count($zdjecia) > 0)
                        <h2 style="font-size:22px;margin:40px 0 0;">Galeria zdjęć</h2>
                        <div class="osp-galeria" data-featherlight-gallery data-featherlight-filter="a">
                            @foreach ($zdjecia as $fota)
                                <a href="{{ \App\Support\Miniatura::url($fota->url, 1920) }}"><img src="{{ \App\Support\Miniatura::url($fota->url, 400) }}" alt="{{ $fota->tytul ?: $q->tytul }}" loading="lazy" decoding="async"></a>
                            @endforeach
                        </div>
                    @endif

                    @if ($q->url !== 'wspieraj-osp-swierzawa-robiac-zakupy-online-program-fanimani-pl')
                        <a href="/b/wspieraj-osp-swierzawa-robiac-zakupy-online-program-fanimani-pl" class="osp-baner-fanimani osp-baner-pod-trescia">
                            <img src="/assets/images/osp.jpg" alt="Wspieraj OSP Świerzawa, robiąc zakupy online" loading="lazy">
                        </a>
                    @endif

                    <div class="osp-udostepnij">
                        Udostępnij:
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $adres }}" target="_blank" rel="noopener" aria-label="Udostępnij na Facebooku"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" onclick="navigator.clipboard && navigator.clipboard.writeText(location.href); this.innerHTML='<i class=&quot;fas fa-check&quot;></i>'; return false;" aria-label="Kopiuj link"><i class="fas fa-link"></i></a>
                        <a href="mailto:?subject={{ rawurlencode($q->tytul) }}&body={{ $adres }}" aria-label="Wyślij e-mailem"><i class="fas fa-envelope"></i></a>
                        <a href="{{ $listaUrl }}" class="osp-btn osp-btn-outline" style="width:auto;height:auto;border-radius:8px;margin-left:auto;background:#fff;"><i class="fas fa-arrow-left"></i> Wróć do listy</a>
                    </div>
                </article>

                <div class="osp-przyklejony">
                    @include('user.partials.panelBoczny', ['bezMenu' => true])
                    @include('user.partials.ospanelBaner')
                </div>
            </div>
        </div>
    </section>

    @if (count($inne) > 0)
    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-sekcja-tl">
                <span class="osp-etykieta">{{ $kategoriaNazwa }}</span>
                <h2>Zobacz również</h2>
            </div>
            <div class="osp-siatka">
                @foreach ($inne->take(3) as $wpis)
                    <div>@include('user.partials.kartaWpisu', ['wpis' => $wpis])</div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <script>
        document.getElementById('trescWpisu').addEventListener('contextmenu', function (e) { e.preventDefault(); });
    </script>
@endsection
