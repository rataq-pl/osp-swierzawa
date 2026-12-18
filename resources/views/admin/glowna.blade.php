@extends('admin.theme')
@section('tytul', 'Pulpit')
@section('tresci')
@php
    $uzytkownik = request()->user();
    $superAdmin = $uzytkownik && $uzytkownik->role === 'super_admin';
    $noweZgloszenia = \App\Http\Controllers\Zgloszenia::nowych();
    $godzina = (int) now('Europe/Warsaw')->format('G');
    $powitanie = $godzina < 5 || $godzina >= 18 ? 'Dobry wieczór' : 'Dzień dobry';
    $kafelki = [
        ['/admin/blog', 'fa-newspaper', 'a-ton-red', $artykuly, 'Wpisy w aktualnościach'],
        ['/admin/zgloszenia?status=nowe', 'fa-user-plus', 'a-ton-amber', $noweZgloszenia, 'Nowe zgłoszenia do OSP'],
        ['/admin/dokumenty', 'fa-folder-open', 'a-ton-green', $dokumenty, 'Zestawy dokumentów'],
        ['/admin/sponsorzy', 'fa-handshake', 'a-ton-blue', $sponsorzy, 'Sponsorzy'],
        [null, 'fa-images', 'a-ton-slate', $zdjecia, 'Zdjęcia w galeriach'],
        [null, 'fa-video', 'a-ton-violet', $video, 'Materiały wideo'],
        ['/admin/kursy', 'fa-clipboard-question', 'a-ton-slate', $testy, 'Testy wiedzy'],
        [$superAdmin ? '/admin/administratorzy' : null, 'fa-users-gear', 'a-ton-slate', $uzytkownicy, 'Administratorzy'],
    ];
@endphp

<div class="a-naglowek">
    <div>
        <h1>{{ $powitanie }}, {{ $uzytkownik->imie ?: $uzytkownik->name }}!</h1>
        <p>Co dziś zmieniamy na stronie OSP Świerzawa?</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/blog/dodaj" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nowy wpis</a>
    </div>
</div>

@if ($noweZgloszenia)
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;">
        <div><h5>Masz {{ $noweZgloszenia }} {{ $noweZgloszenia === 1 ? 'nowe zgłoszenie' : ($noweZgloszenia < 5 ? 'nowe zgłoszenia' : 'nowych zgłoszeń') }} do OSP</h5><p>Ktoś czeka na telefon – oddzwoń i zmień status zgłoszenia.</p></div>
        <a href="/admin/zgloszenia?status=nowe" class="btn btn-dark btn-sm">Przejdź do zgłoszeń</a>
    </div>
@endif

<div class="row">
    @foreach ($kafelki as [$link, $ikona, $ton, $wartosc, $etykieta])
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card h-100">
                @if ($link)<a href="{{ $link }}" class="a-stat">@else<div class="a-stat">@endif
                    <div class="a-stat-ikona {{ $ton }}"><i class="fa-solid {{ $ikona }}"></i></div>
                    <div>
                        <div class="a-stat-wartosc">{{ $wartosc }}</div>
                        <div class="a-stat-etykieta">{{ $etykieta }}</div>
                    </div>
                @if ($link)</a>@else</div>@endif
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>Ostatnie wpisy</h2>
                <a href="/admin/blog" class="small font-weight-bold">Wszystkie →</a>
            </div>
            @if ($artykulyOstatnie->isEmpty())
                <div class="a-pusto"><i class="fa-regular fa-newspaper"></i>Brak wpisów.</div>
            @else
                <ul class="a-lista-wpisow">
                    @foreach ($artykulyOstatnie as $wpis)
                        <li>
                            @if ($wpis->zdjecie)<img src="{{ $wpis->zdjecie }}" alt="" class="a-miniatura" loading="lazy">@else<span class="a-miniatura"></span>@endif
                            <div class="flex-grow-1" style="min-width:0;">
                                <a href="/admin/blog/edytuj/{{ $wpis->id }}" class="a-tytul-wiersza d-block text-truncate">{{ $wpis->tytul }}</a>
                                <span class="small text-muted">{{ $wpis->kategoria && $wpis->kategoria !== '#' ? $wpis->kategoria : 'Bez kategorii' }}</span>
                            </div>
                            <a href="/b/{{ $wpis->url }}" target="_blank" class="btn btn-light btn-sm btn-ikona" title="Zobacz na stronie"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header"><h2>Szybkie akcje</h2></div>
            <div class="card-body">
                <div class="a-szybkie">
                    <a href="/admin/blog/dodaj"><i class="fa-solid fa-pen-to-square a-ton-red"></i> Nowy wpis</a>
                    <a href="/admin/dokumenty/dodaj"><i class="fa-solid fa-file-arrow-up a-ton-green"></i> Dodaj dokumenty</a>
                    <a href="/admin/sponsorzy/dodaj"><i class="fa-solid fa-handshake a-ton-blue"></i> Dodaj sponsora</a>
                    <a href="/admin/kursy/dodaj"><i class="fa-solid fa-clipboard-question a-ton-slate"></i> Nowy test</a>
                    <a href="/admin/zgloszenia"><i class="fa-solid fa-user-plus a-ton-amber"></i> Zgłoszenia</a>
                    <a href="/admin/profile"><i class="fa-solid fa-key a-ton-violet"></i> Tokeny API</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
