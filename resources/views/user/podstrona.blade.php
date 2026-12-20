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

    @include('user.partials.naglowekStrony', [
        'naglowek' => $q->tytul,
        'okruszki' => [['O nas', null], [$q->tytul, null]],
    ])

    <section class="osp-sekcja">
        <div class="container">
            <div class="osp-uklad">
                <article class="osp-artykul">
                    @if (!empty($q->zdjecie))
                        <figure class="osp-artykul-foto">
                            <img src="{{ \App\Support\Miniatura::url($q->zdjecie, 1200) }}" alt="{{ $q->tytul }} – OSP Świerzawa" itemprop="image">
                        </figure>
                    @endif
                    <div id="trescWpisu" class="osp-tresc">
                        {!! $tresc !!}
                    </div>
                    @include('user.partials.autorStrony', ['aktualizacja' => $q->updated_at ?? null])
                </article>
                @include('user.partials.panelBoczny')
            </div>
        </div>
    </section>
@endsection
