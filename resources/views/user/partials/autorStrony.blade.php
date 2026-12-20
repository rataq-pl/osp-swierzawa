{{-- Box autora pod treścią podstron. Opcjonalnie: $aktualizacja (data/Carbon) - data ostatniej zmiany treści --}}
@php
    $aktualizacja = !empty($aktualizacja) ? \Carbon\Carbon::parse($aktualizacja)->format('d.m.Y') : null;
@endphp
<aside class="osp-autor" itemscope itemtype="https://schema.org/Person">
    <picture class="osp-autor-foto">
        <source type="image/webp" srcset="/assets/images/autor/mateusz-ratajczak.webp">
        <img src="/assets/images/autor/mateusz-ratajczak.jpg" alt="Mateusz Ratajczak" width="88" height="88" loading="lazy" decoding="async" itemprop="image">
    </picture>
    <div class="osp-autor-tresc">
        <span class="osp-autor-etykieta">Autor strony</span>
        <h3 itemprop="name">Mateusz Ratajczak</h3>
        <p class="osp-autor-rola" itemprop="jobTitle">Osoba odpowiedzialna za stronę WWW · Ratownik OSP Świerzawa</p>
        <p>Strażak OSP od 2013 roku. Prowadzi stronę jednostki – publikuje relacje z działań, dokumenty i informacje dla mieszkańców gminy Świerzawa. Widzisz błąd albo coś jest nieaktualne? <a href="/kontakt">Daj znać</a>.</p>
        @if ($aktualizacja)
            <span class="osp-autor-data"><i class="far fa-clock"></i>Ostatnia aktualizacja: {{ $aktualizacja }}</span>
        @endif
    </div>
</aside>
