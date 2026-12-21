@extends('user.theme')
@push('style')
    <link rel="stylesheet" href="/assets/css/muzeum.css?v={{ filemtime(public_path('assets/css/muzeum.css')) }}">
@endpush
@section('tresci')
    @php
        // protokół potrafi zacząć się na stronie, na której kończy się poprzedni - liczymy strony bez powtórzeń
        $stron = collect($eksponaty)->flatMap(fn ($e) => array_column($e['skany'], 'plik'))->unique()->count();
        $pierwszy = $eksponaty[0];
        $ostatni = end($eksponaty);
        // dane dla aplikacji Vue - bez treści po stronie serwera, którą i tak renderuje sama
        $daneMuzeum = [
            'eksponaty' => $eksponaty,
            'lata' => $lata,
            'statystyki' => ['eksponatow' => count($eksponaty), 'stron' => $stron, 'od' => $pierwszy['rok'], 'do' => $ostatni['rok']],
        ];
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => 'Wirtualne muzeum',
        'okruszki' => [['O nas', null], [$q->tytul, null]],
        'opis' => 'Oryginalne protokoły Ochotniczej Straży Pożarnej w Świerzawie – zeskanowane strona po stronie, przepisane i gotowe do przeczytania lub odsłuchania. Od zebrania założycielskiego w listopadzie 1945 roku.',
    ])

    {{-- Aplikacja muzeum (Vue). Bez JS zostaje poniższa wersja: lista protokołów ze skanami i pełną transkrypcją. --}}
    <div id="muzeum" class="muz" v-cloak>
        <section class="osp-sekcja">
            <div class="container">
                @foreach ($eksponaty as $e)
                    <article class="muz-statyczny" id="eksponat-{{ $e['id'] }}">
                        <p class="osp-etykieta">{{ $e['etykieta'] }} · {{ $e['dataSlownie'] }}</p>
                        <h2>{{ $e['tytul'] }}</h2>
                        <p>{{ $e['opis'] }}</p>
                        <p>
                            @foreach ($e['skany'] as $s)
                                <a href="{{ $s['plik'] }}"><img src="{{ $s['miniatura'] }}" alt="Skan strony {{ $s['nr'] }} – {{ $e['etykieta'] }}, {{ $e['dataSlownie'] }}" width="160" loading="lazy"></a>
                            @endforeach
                        </p>
                        <details>
                            <summary>Transkrypcja protokołu</summary>
                            @foreach ($e['akapity'] as $b)
                                @if ($b['typ'] === 'strona')
                                    <p><small>— strona {{ $b['strona'] }} —</small></p>
                                @elseif ($b['typ'] === 'ol')
                                    <ol start="{{ $b['start'] }}">@foreach ($b['punkty'] as $pkt)<li>{{ $pkt }}</li>@endforeach</ol>
                                @elseif ($b['typ'] === 'ul')
                                    <ul>@foreach ($b['punkty'] as $pkt)<li>{{ $pkt }}</li>@endforeach</ul>
                                @else
                                    <p>{!! nl2br(e($b['tekst'])) !!}</p>
                                @endif
                            @endforeach
                        </details>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
    <script type="application/json" id="muzeum-dane">@json($daneMuzeum, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)</script>

    @if ($prezesi)
        <section class="osp-sekcja osp-szara">
            <div class="container">
                <div class="osp-sekcja-tl">
                    <span class="osp-etykieta">Ludzie</span>
                    <h2>Poczet prezesów</h2>
                </div>
                <div class="osp-hist-ludzie">
                    <div class="osp-boks">
                        <ul class="osp-hist-lista">
                            @foreach ($prezesi as $p)
                                <li><span>{{ $p['lata'] }}</span><strong>{{ $p['osoba'] }}</strong>@if ($p['uwaga'])<small>{{ $p['uwaga'] }}</small>@endif</li>
                            @endforeach
                        </ul>
                        <p class="osp-hist-uwaga">Lista jest w trakcie uzupełniania.</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="osp-sekcja">
        <div class="container">
            <div class="osp-autor-waski">
                @include('user.partials.autorStrony', ['aktualizacja' => $q->updated_at ?? null])
            </div>
            <div class="osp-hist-cta">
                <div>
                    <span class="osp-etykieta">Pomóż nam</span>
                    <h2>Masz stare zdjęcia, dokumenty albo wspomnienia?</h2>
                    <p>Muzeum rośnie z każdym zeskanowanym rokiem. Szukamy zwłaszcza zdjęć dawnych wozów i akcji, legitymacji, dyplomów i wycinków z gazet. Chętnie zeskanujemy pamiątki i oddamy oryginały.</p>
                </div>
                <div class="osp-hist-cta-przyciski">
                    <a href="/kontakt" class="osp-btn osp-btn-red">Napisz do nas <i class="fas fa-arrow-right"></i></a>
                    <a href="mailto:biuro@osp-swierzawa.pl" class="osp-btn osp-btn-outline">biuro@osp-swierzawa.pl</a>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('skrypty')
    <script type="module" src="/js/muzeum.js?v={{ filemtime(public_path('js/muzeum.js')) }}"></script>
@endpush
