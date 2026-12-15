@extends('user.theme')
@section('tresci')
    @php
        $sciezka = request()->segment(1);
        $filtry = [
            ['Działania ratownicze', 'dzialania-ratownicze'],
            ['Kampanie', 'kampanie'],
            ['MDP', 'MDP'],
        ];
        $opisy = [
            'dzialania-ratownicze' => 'Relacje z interwencji naszej jednostki – pożary, wypadki drogowe, zdarzenia pogodowe i inne działania ratownicze.',
            'kampanie' => 'Kampanie społeczne i porady, dzięki którym łatwiej uniknąć zagrożeń.',
            'MDP' => 'Z życia Młodzieżowej Drużyny Pożarniczej OSP Świerzawa.',
        ];
        $pierwszy = $wpisy->first();
    @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => $co,
        'okruszki' => [['Aktualności', null]],
        'opis' => $opisy[$sciezka] ?? null,
    ])

    <section class="osp-sekcja osp-szara">
        <div class="container">
            <nav class="osp-lista-filtry" aria-label="Kategorie wpisów">
                @foreach ($filtry as $f)
                    <a href="/{{ $f[1] }}" class="{{ $sciezka === $f[1] ? 'aktywny' : '' }}">{{ $f[0] }}</a>
                @endforeach
            </nav>

            @if ($pierwszy)
                <div class="wpisBlog" style="margin-bottom:28px">
                    @include('user.partials.kartaWpisu', ['wpis' => $pierwszy, 'duza' => true])
                </div>
            @endif

            <div class="osp-siatka" id="listaWpisow">
                @foreach ($wpisy->slice(1) as $wpis)
                    <div class="wpisBlog">@include('user.partials.kartaWpisu', ['wpis' => $wpis])</div>
                @endforeach
                <div id="noweDodaj"></div>
            </div>

            @if ($wszystkich > count($wpisy))
                <div class="osp-wiecej-wpisow">
                    <button type="button" id="pokazWiecejWpisow" class="osp-btn osp-btn-red" data-src="{{ $sciezka }}" data-wszystkich="{{ $wszystkich }}">
                        Pokaż starsze wpisy <i class="fas fa-arrow-down"></i>
                    </button>
                </div>
            @endif
        </div>
    </section>
@endsection
