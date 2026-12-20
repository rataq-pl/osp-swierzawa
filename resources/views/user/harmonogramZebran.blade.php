@extends('user.theme')
@section('tresci')
    @php
        $pierwsze = $zebrania[0]['data'];
        $ostatnie = end($zebrania)['data'];
        $najblizsze = collect($zebrania)->firstWhere('najblizsze', true);
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => 'Harmonogram zebrań 2026',
        'okruszki' => [['Warte uwagi', null], ['Harmonogram zebrań 2026', null]],
        'opis' => 'Walne zebrania sprawozdawcze za 2026 rok w jednostkach OSP z terenu Miasta i Gminy Świerzawa.',
        'meta' => '<span><i class="far fa-calendar"></i>'.$pierwsze->translatedFormat('j F').' – '.$ostatnie->translatedFormat('j F Y').'</span>'
            .'<span><i class="fas fa-users"></i>'.count($zebrania).' jednostek OSP</span>',
    ])

    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-uklad">
                <div>
                    @if ($najblizsze)
                        <div class="osp-zeb-najblizsze">
                            <span class="osp-etykieta">Najbliższe zebranie</span>
                            <h2>OSP {{ $najblizsze['jednostka'] }}</h2>
                            <p>
                                <span><i class="far fa-calendar"></i>{{ $najblizsze['data']->translatedFormat('l, j F Y') }}</span>
                                <span><i class="far fa-clock"></i>godz. {{ $najblizsze['data']->format('H:i') }}</span>
                                <span><i class="fas fa-location-dot"></i>{{ $najblizsze['miejsce'] }}</span>
                            </p>
                        </div>
                    @endif

                    <ol class="osp-zeb-lista">
                        @foreach ($zebrania as $z)
                            <li class="osp-zeb {{ $z['odbyte'] ? 'osp-zeb-odbyte' : '' }} {{ $z['najblizsze'] ? 'osp-zeb-aktywne' : '' }}">
                                <time class="osp-zeb-data" datetime="{{ $z['data']->format('Y-m-d\TH:i') }}">
                                    <strong>{{ $z['data']->format('j') }}</strong>
                                    <span>{{ $z['data']->translatedFormat('M') }}</span>
                                    <small>{{ $z['data']->format('Y') }}</small>
                                </time>
                                <div class="osp-zeb-tresc">
                                    <h3>OSP {{ $z['jednostka'] }}</h3>
                                    <p>
                                        <span><i class="far fa-calendar"></i>{{ $z['data']->translatedFormat('l') }}</span>
                                        <span><i class="far fa-clock"></i>godz. {{ $z['data']->format('H:i') }}</span>
                                        <span><i class="fas fa-location-dot"></i>{{ $z['miejsce'] }}</span>
                                    </p>
                                </div>
                                @if ($z['odbyte'])
                                    <span class="osp-zeb-status"><i class="fas fa-check"></i>Odbyło się</span>
                                @elseif ($z['najblizsze'])
                                    <span class="osp-zeb-status osp-zeb-status-red">Najbliższe</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>

                    <div class="osp-dok-info">
                        <i class="fas fa-circle-info"></i>
                        <p>Zebrania podsumowują okres sprawozdawczy <strong>od 1 stycznia do 31 grudnia 2026 r.</strong> Z ramienia Zarządu Oddziału Miejsko-Gminnego ZOSP RP w Świerzawie zebrania obsługują: <strong>{{ $prowadzacy }}</strong>. Pytania? <a href="/kontakt">Napisz do nas</a>.</p>
                    </div>

                    <a href="{{ $skan }}" class="osp-zeb-skan" data-featherlight="image">
                        <img src="{{ $skan }}" alt="Skan harmonogramu walnych zebrań sprawozdawczych OSP za 2026 r." loading="lazy" width="1800" height="1355">
                        <span><i class="fas fa-magnifying-glass-plus"></i>Powiększ oryginalny dokument (ZMG OSP RP w Świerzawie, 08.12.2026)</span>
                    </a>

                    @include('user.partials.autorStrony')
                </div>
                @include('user.partials.panelBoczny')
            </div>
        </div>
    </section>

    <script type="application/ld+json">
        {!! json_encode(array_map(fn ($z) => [
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => 'Walne zebranie sprawozdawcze OSP '.$z['jednostka'],
            'startDate' => $z['data']->toIso8601String(),
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'location' => ['@type' => 'Place', 'name' => $z['miejsce'].' – '.$z['jednostka'], 'address' => $z['jednostka'].', gmina Świerzawa'],
            'organizer' => ['@type' => 'Organization', 'name' => 'OSP '.$z['jednostka']],
        ], $zebrania), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endsection
