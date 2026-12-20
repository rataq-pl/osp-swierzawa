@extends('user.theme')
@section('tresci')
    @php
        $H = \App\Support\Historia::class;
        $protokoly = $historia['protokoly'];
        $prezesi = $historia['prezesi'];
        // imienna lista pierwszej sekcji - najdłuższa lista numerowana w protokole nr 3
        $sekcja = collect($protokoly[3]['bloki'] ?? [])->where('typ', 'ol')->sortByDesc(fn ($b) => count($b['punkty']))->first();
        $sekcja = $sekcja && count($sekcja['punkty']) >= 5 ? $sekcja['punkty'] : [];
        $zarzad = [
            ['Prezes', 'Bolesław Moskwa', 'od 23.11.1945'],
            ['Naczelnik / komendant', 'Józef Nawrot', 'od 22.11.1945'],
            ['Sekretarz', 'Czesław Polański', 'od 22.11.1945'],
            ['Skarbnik', 'Marian Okoń', 'w 1946 r. funkcję przejął Jan Pietrzak'],
        ];
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => $q->tytul,
        'okruszki' => [['O nas', null], [$q->tytul, null]],
        'opis' => 'Od pierwszego zebrania w listopadzie 1945 roku – początki Ochotniczej Straży Pożarnej w Świerzawie, spisane z oryginalnych protokołów.',
    ])

    {{-- Wstęp + liczby --}}
    <section class="osp-sekcja">
        <div class="container">
            <div class="osp-hist-wstep">
                <div>
                    <span class="osp-etykieta">Od 1945 roku</span>
                    <h2>Straż, którą mieszkańcy założyli od zera</h2>
                    <p class="osp-hist-lead">Jesień 1945 roku. W pierwszych powojennych miesiącach Świerzawa nosi jeszcze nazwę <strong>Szunów</strong> – i tak zapisano ją w protokołach. 22 listopada w świetlicy stołówki miejskiej mieszkańcy zbierają się, żeby powołać Ochotniczą Straż Pożarną.</p>
                    <p>Poniżej przedstawiamy przepisane protokoły z pierwszych zebrań: kto tworzył jednostkę, jak zbierano pieniądze na sprzęt, jak ustalano ćwiczenia i czym jeżdżono do pożarów. Każdy protokół można rozwinąć i przeczytać w całości.</p>
                </div>
                <div class="osp-hist-liczby">
                    @foreach ($H::LICZBY as [$liczba, $opis])
                        <div><strong>{{ $liczba }}</strong><span>{{ $opis }}</span></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Ludzie początków --}}
    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-sekcja-tl">
                <span class="osp-etykieta">Ludzie początków</span>
                <h2>Ci, od których wszystko się zaczęło</h2>
            </div>
            <div class="osp-hist-ludzie">
                <div class="osp-boks">
                    <h4><i class="fas fa-users"></i> Pierwszy zarząd</h4>
                    <ul class="osp-hist-lista">
                        @foreach ($zarzad as [$funkcja, $osoba, $uwaga])
                            <li><span>{{ $funkcja }}</span><strong>{{ $osoba }}</strong><small>{{ $uwaga }}</small></li>
                        @endforeach
                    </ul>
                </div>
                @if ($sekcja)
                    <div class="osp-boks">
                        <h4><i class="fas fa-fire-extinguisher"></i> Pierwsza sekcja <small>27.11.1945</small></h4>
                        <ol class="osp-hist-sekcja">
                            @foreach ($sekcja as $osoba)
                                <li>{{ $osoba }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif
                @if ($prezesi)
                    <div class="osp-boks">
                        <h4><i class="fas fa-medal"></i> Poczet prezesów</h4>
                        <ul class="osp-hist-lista">
                            @foreach ($prezesi as $p)
                                <li><span>{{ $p['lata'] }}</span><strong>{{ $p['osoba'] }}</strong>@if ($p['uwaga'])<small>{{ $p['uwaga'] }}</small>@endif</li>
                            @endforeach
                        </ul>
                        <p class="osp-hist-uwaga">Lista jest w trakcie uzupełniania.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Oś czasu protokołów --}}
    <section class="osp-sekcja">
        <div class="container">
            <div class="osp-sekcja-tl">
                <span class="osp-etykieta">Kronika 1945–1946</span>
                <h2>Protokoły z pierwszych zebrań</h2>
                <p>Najważniejsze ustalenia w skrócie – a pod każdym wpisem pełna treść protokołu.</p>
            </div>

            <ol class="osp-os">
                @foreach ($protokoly as $nr => $p)
                    @php $o = $H::OPISY[$nr] ?? null; @endphp
                    <li class="osp-os-wpis" id="protokol-{{ $nr }}">
                        <div class="osp-os-data">
                            <span class="osp-os-nr">Protokół nr {{ $nr }}</span>
                            @if ($o)<strong>{{ $o['data'] }}</strong>@endif
                        </div>
                        <article class="osp-os-karta">
                            <h3>{{ $o['tytul'] ?? $p['podtytul'] ?? 'Protokół nr '.$nr }}</h3>
                            @if ($o && ($o['miejsce'] || $o['obecni']))
                                <div class="osp-os-meta">
                                    @if ($o['miejsce'])<span><i class="fas fa-location-dot"></i> {{ $o['miejsce'] }}</span>@endif
                                    @if ($o['obecni'])<span><i class="fas fa-user-group"></i> {{ $o['obecni'] }} obecnych</span>@endif
                                </div>
                            @endif
                            @if ($o)<p>{{ $o['opis'] }}</p>@endif
                            @if ($o && $o['ciekawostka'])
                                <div class="osp-os-ciekawostka"><i class="fas fa-lightbulb"></i><span><strong>Ciekawostka:</strong> {{ $o['ciekawostka'] }}</span></div>
                            @endif
                            <details class="osp-os-protokol" @if (!$o) open @endif>
                                <summary>Przeczytaj pełny protokół</summary>
                                <div class="osp-os-tekst">
                                    @if ($p['podtytul'])<p class="osp-os-podtytul">{{ $p['podtytul'] }}</p>@endif
                                    @foreach ($p['bloki'] as $b)
                                        @if ($b['typ'] === 'p')
                                            <p>{{ $b['tekst'] }}</p>
                                        @elseif ($b['typ'] === 'ol')
                                            <ol start="{{ $b['start'] }}">@foreach ($b['punkty'] as $pkt)<li>{{ $pkt }}</li>@endforeach</ol>
                                        @else
                                            <ul>@foreach ($b['punkty'] as $pkt)<li>{{ $pkt }}</li>@endforeach</ul>
                                        @endif
                                    @endforeach
                                </div>
                            </details>
                        </article>
                    </li>
                @endforeach
                @if ($historia['ciagDalszy'])
                    <li class="osp-os-wpis osp-os-cdn">
                        <div class="osp-os-data"><strong>Ciąg dalszy</strong></div>
                        <div class="osp-os-karta"><p>Kolejne protokoły są właśnie przepisywane z oryginalnych ksiąg. Zajrzyj tu za jakiś czas.</p></div>
                    </li>
                @endif
            </ol>
        </div>
    </section>

    {{-- Zachęta do uzupełniania historii --}}
    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-autor-waski">
                @include('user.partials.autorStrony', ['aktualizacja' => $q->updated_at ?? null])
            </div>
            <div class="osp-hist-cta">
                <div>
                    <span class="osp-etykieta">Pomóż nam</span>
                    <h2>Masz stare zdjęcia, dokumenty albo wspomnienia?</h2>
                    <p>Uzupełniamy historię jednostki – zwłaszcza poczet prezesów i naczelników oraz zdjęcia dawnych wozów i akcji. Chętnie zeskanujemy pamiątki i oddamy oryginały.</p>
                </div>
                <div class="osp-hist-cta-przyciski">
                    <a href="/kontakt" class="osp-btn osp-btn-red">Napisz do nas <i class="fas fa-arrow-right"></i></a>
                    <a href="mailto:biuro@osp-swierzawa.pl" class="osp-btn osp-btn-outline">biuro@osp-swierzawa.pl</a>
                </div>
            </div>
        </div>
    </section>
@endsection
