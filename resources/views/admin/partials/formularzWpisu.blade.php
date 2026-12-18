{{-- Formularz wpisu (dodawanie i edycja). $q = wpis albo null przy dodawaniu. --}}
@php
    $kategorie = ['Zdarzenia', 'MDP', 'Kampanie'];
    $edycja = (bool) $q;
@endphp
<form method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="w-tytul">Tytuł</label>
                        <input type="text" id="w-tytul" name="tytul" value="{{ $q->tytul ?? '' }}" class="form-control form-control-lg" placeholder="np. Pożar stodoły w Rzeszówku" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="w-tresc">Treść</label>
                        <textarea id="w-tresc" name="tresc" class="edytor form-control">{{ $q->tresc ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card mb-4">
                <div class="card-header"><h2>Publikacja</h2></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="w-kategoria">Kategoria</label>
                        <select id="w-kategoria" name="kategoria" class="form-control">
                            <option value="#">Wybierz z listy</option>
                            @foreach ($kategorie as $k)
                                <option value="{{ $k }}" @selected(($q->kategoria ?? '') === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label for="w-url">Adres wpisu</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text" style="border-radius:8px 0 0 8px;background:#fafbfc;color:var(--a-muted);font-size:13px;">/b/</span></div>
                            <input type="text" id="w-url" name="url" value="{{ $q->url ?? '' }}" class="form-control" placeholder="pozar-stodoly-w-rzeszowku" required>
                        </div>
                        <small class="form-text">{{ $edycja ? 'Zmiana adresu zepsuje stare linki do wpisu.' : 'Uzupełnia się sam na podstawie tytułu.' }}</small>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h2>{{ $edycja ? 'Zdjęcie główne' : 'Zdjęcia' }}</h2></div>
                <div class="card-body">
                    @if ($edycja)
                        @if ($q->zdjecie)<img src="{{ $q->zdjecie }}" alt="" class="a-podglad-zdjecia">@endif
                        <input type="hidden" name="zdjecieTeraz" value="{{ $q->zdjecie }}">
                        <label class="a-plik"><i class="fa-solid fa-image"></i> Wybierz nowe zdjęcie<input type="file" name="zdjecie" accept="image/*"></label>
                        <small class="form-text">Zostaw puste, żeby zachować obecne. Kolejne zdjęcia dodasz w <a href="/admin/galeria/{{ $q->id }}">galerii wpisu</a>.</small>
                    @else
                        <label class="a-plik"><i class="fa-solid fa-images"></i> Wybierz zdjęcia<input type="file" name="zdjecia[]" accept="image/*" multiple required></label>
                        <small class="form-text">Pierwsze zdjęcie będzie miniaturą wpisu, pozostałe trafią do galerii.</small>
                    @endif
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fa-solid fa-check"></i> {{ $edycja ? 'Zapisz zmiany' : 'Opublikuj wpis' }}</button>
            @if ($edycja)
                <a href="/b/{{ $q->url }}" target="_blank" class="btn btn-light btn-block mt-2"><i class="fa-solid fa-arrow-up-right-from-square"></i> Zobacz na stronie</a>
            @endif
        </div>
    </div>
</form>
@unless ($edycja)
    @section('skrypty')
    <script>
        // adres wpisu z tytułu, dopóki ktoś nie wpisze go ręcznie
        (function () {
            var tytul = document.getElementById('w-tytul'), url = document.getElementById('w-url'), reczny = false;
            var mapa = {'ą':'a','ć':'c','ę':'e','ł':'l','ń':'n','ó':'o','ś':'s','ź':'z','ż':'z'};
            url.addEventListener('input', function () { reczny = url.value !== ''; });
            tytul.addEventListener('input', function () {
                if (reczny) return;
                url.value = tytul.value.toLowerCase().replace(/[ąćęłńóśźż]/g, function (z) { return mapa[z]; })
                    .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
            });
        })();
    </script>
    @endsection
@endunless
