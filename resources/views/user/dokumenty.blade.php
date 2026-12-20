@extends('user.theme')
@section('tresci')
    @php
        $typy = [
            'pdf' => ['PDF', 'fa-file-pdf', '#d3141b'],
            'doc' => ['Word', 'fa-file-word', '#2b579a'],
            'docx' => ['Word', 'fa-file-word', '#2b579a'],
            'odt' => ['Dokument', 'fa-file-lines', '#2b579a'],
            'xls' => ['Excel', 'fa-file-excel', '#217346'],
            'xlsx' => ['Excel', 'fa-file-excel', '#217346'],
            'zip' => ['ZIP', 'fa-file-zipper', '#6b7280'],
            'jpg' => ['Obraz', 'fa-file-image', '#8b5cf6'],
            'jpeg' => ['Obraz', 'fa-file-image', '#8b5cf6'],
            'png' => ['Obraz', 'fa-file-image', '#8b5cf6'],
        ];
        $rozmiar = function ($bajty) {
            if ($bajty >= 1048576) return number_format($bajty / 1048576, 1, ',', ' ').' MB';
            return max(1, round($bajty / 1024)).' KB';
        };
        $lista = [];
        foreach ($dokumenty as $d) {
            $pliki = [];
            foreach (array_filter(array_map('trim', explode(',', (string) $d->dokumenty))) as $sciezka) {
                $ext = strtolower(pathinfo($sciezka, PATHINFO_EXTENSION));
                $lokalny = public_path(ltrim(rawurldecode($sciezka), '/'));
                $pliki[] = [
                    'url' => str_starts_with($sciezka, 'http') ? $sciezka : implode('/', array_map('rawurlencode', explode('/', $sciezka))),
                    'ext' => strtoupper($ext ?: 'plik'),
                    'typ' => $typy[$ext] ?? ['Plik', 'fa-file', '#6b7280'],
                    'rozmiar' => is_file($lokalny) ? $rozmiar(filesize($lokalny)) : null,
                ];
            }
            $lista[] = ['d' => $d, 'pliki' => $pliki, 'glowny' => $pliki[0]['typ'] ?? ['Plik', 'fa-file', '#6b7280']];
        }
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => 'Dokumenty',
        'okruszki' => [['O nas', null], ['Dokumenty', null]],
        'opis' => 'Wzory druków i dokumenty jednostki do pobrania. Pliki otworzysz w przeglądarce albo w edytorze tekstu.',
    ])

    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-uklad">
                <div>
                    @if (count($lista) > 5)
                        <div class="osp-dok-szukaj">
                            <i class="fas fa-magnifying-glass"></i>
                            <input type="search" id="szukajDokumentu" placeholder="Szukaj dokumentu…" aria-label="Szukaj dokumentu">
                        </div>
                    @endif

                    <div class="osp-dok-lista" id="listaDokumentow">
                        @forelse ($lista as $poz)
                            <article class="osp-dok" data-szukaj="{{ mb_strtolower($poz['d']->nazwa.' '.$poz['d']->opis) }}">
                                <span class="osp-dok-ikona" style="--kolor: {{ $poz['glowny'][2] }}"><i class="far {{ $poz['glowny'][1] }}"></i></span>
                                <div class="osp-dok-tresc">
                                    <h2>{{ $poz['d']->nazwa }}</h2>
                                    @if ($poz['d']->opis)<p>{{ $poz['d']->opis }}</p>@endif
                                    @if (!empty($poz['d']->created_at))
                                        <span class="osp-dok-data"><i class="far fa-calendar"></i>Dodano {{ \Carbon\Carbon::parse($poz['d']->created_at)->format('d.m.Y') }}</span>
                                    @endif
                                </div>
                                <div class="osp-dok-pliki">
                                    @foreach ($poz['pliki'] as $plik)
                                        <a href="{{ $plik['url'] }}" class="osp-dok-plik" target="_blank" rel="noopener" style="--kolor: {{ $plik['typ'][2] }}" aria-label="Pobierz {{ $poz['d']->nazwa }} ({{ $plik['ext'] }})">
                                            <i class="far {{ $plik['typ'][1] }}"></i>
                                            <span><strong>{{ $plik['ext'] }}</strong>@if ($plik['rozmiar'])<small>{{ $plik['rozmiar'] }}</small>@endif</span>
                                            <i class="fas fa-download osp-dok-pobierz"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </article>
                        @empty
                            <div class="osp-boks"><p style="margin:0">Na razie nie opublikowaliśmy żadnych dokumentów.</p></div>
                        @endforelse
                        <p class="osp-dok-brak" hidden>Nie znaleziono dokumentu o takiej nazwie.</p>
                    </div>

                    <div class="osp-dok-info">
                        <i class="fas fa-circle-info"></i>
                        <p><strong>Pliki PDF</strong> wydrukujesz bez zmian, a <strong>pliki Word (DOC)</strong> możesz wypełnić na komputerze. Nie możesz otworzyć dokumentu albo szukasz innego druku? <a href="/kontakt">Napisz do nas</a>.</p>
                    </div>
                    @include('user.partials.autorStrony', ['aktualizacja' => $dokumenty->max('created_at')])
                </div>
                @include('user.partials.panelBoczny')
            </div>
        </div>
    </section>

    @if (count($lista) > 5)
    <script>
        (function () {
            var pole = document.getElementById('szukajDokumentu');
            var brak = document.querySelector('.osp-dok-brak');
            pole.addEventListener('input', function () {
                var fraza = pole.value.trim().toLowerCase(), widoczne = 0;
                document.querySelectorAll('.osp-dok').forEach(function (el) {
                    var pasuje = el.getAttribute('data-szukaj').indexOf(fraza) !== -1;
                    el.hidden = !pasuje;
                    if (pasuje) widoczne++;
                });
                brak.hidden = widoczne > 0;
            });
        })();
    </script>
    @endif
@endsection
