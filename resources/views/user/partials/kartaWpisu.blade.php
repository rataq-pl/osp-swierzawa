@php
    $link = '/b/'.$wpis->url;
    $data = \App\Http\Controllers\Blog::data($wpis);
    $autor = \App\Http\Controllers\Blog::autor($wpis->autor);
    $duza = $duza ?? false;
@endphp
<article class="osp-karta{{ $duza ? ' osp-karta-duza' : '' }}">
    <a href="{{ $link }}" class="osp-karta-foto" aria-hidden="true" tabindex="-1">
        <img src="{{ \App\Support\Miniatura::url($wpis->zdjecie, $duza ? 1200 : 700) }}" alt="" loading="lazy" decoding="async" width="700" height="438">
        <span class="osp-plakietka{{ mb_strtolower((string) $wpis->kategoria) === 'zdarzenia' ? ' osp-plakietka-red' : '' }}">{{ \App\Http\Controllers\Blog::nazwaKategorii($wpis->kategoria) }}</span>
    </a>
    <div class="osp-karta-tresc">
        @if ($data || $autor)
        <ul class="osp-meta">
            @if ($data)<li><i class="far fa-calendar"></i>{{ $data }}</li>@endif
            @if ($autor)<li><i class="far fa-user"></i>{{ $autor }}</li>@endif
        </ul>
        @endif
        <h3><a href="{{ $link }}">{{ $wpis->tytul }}</a></h3>
        <p>{{ \App\Http\Controllers\Blog::zajawka($wpis->tresc, $duza ? 45 : 26) }}</p>
        <a href="{{ $link }}" class="osp-wiecej" aria-label="Czytaj dalej: {{ $wpis->tytul }}">Czytaj dalej <i class="fas fa-arrow-right"></i></a>
    </div>
</article>
