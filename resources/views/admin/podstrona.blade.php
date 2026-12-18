@extends('admin.theme')
@section('tytul', 'Podstrona: '.$q->tytul)
@section('tresci')
<div class="a-naglowek">
    <div>
        <span class="a-wstecz">Podstrony</span>
        <h1>{{ $q->tytul }}</h1>
    </div>
    <div class="a-akcje">
        <a href="/{{ $q->url }}" target="_blank" class="btn btn-light"><i class="fa-solid fa-arrow-up-right-from-square"></i> Zobacz na stronie</a>
    </div>
</div>

{!! $komunikat !!}

<form method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="p-tytul">Tytuł</label>
                        <input type="text" id="p-tytul" name="tytul" class="form-control form-control-lg" value="{{ $q->tytul }}" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Treść</label>
                        <textarea name="tresc" class="edytor">{{ $q->tresc }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card mb-4">
                <div class="card-header"><h2>Zdjęcie nagłówka</h2></div>
                <div class="card-body">
                    <input type="hidden" name="zdjecieTeraz" value="{{ $q->zdjecie }}">
                    @if ($q->zdjecie)<img src="{{ $q->zdjecie }}" alt="" class="a-podglad-zdjecia">@endif
                    <label class="a-plik"><i class="fa-solid fa-image"></i> Wybierz nowe zdjęcie<input type="file" name="zdjecie" accept="image/*"></label>
                    <small class="form-text">Zostaw puste, żeby zachować obecne.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fa-solid fa-check"></i> Zapisz zmiany</button>
        </div>
    </div>
</form>
@endsection
