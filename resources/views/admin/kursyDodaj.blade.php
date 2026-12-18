@extends('admin.theme')
@section('tytul', 'Nowy test')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/kursy" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Testy wiedzy</a>
        <h1>Nowy test</h1>
    </div>
</div>
{!! $komunikat !!}
<div class="card" style="max-width:720px;">
    <form method="POST" enctype="multipart/form-data" autocomplete="off" class="card-body">
        @csrf
        <div class="form-group">
            <label for="k-tytul">Tytuł</label>
            <input type="text" id="k-tytul" name="tytul" class="form-control" placeholder="np. Pierwsza pomoc" required>
        </div>
        <div class="form-group">
            <label for="k-url">Adres</label>
            <input type="text" id="k-url" name="url" class="form-control" placeholder="np. pierwsza-pomoc" required>
        </div>
        <div class="form-group">
            <label for="k-opis">Opis</label>
            <input type="text" id="k-opis" name="opis" class="form-control" placeholder="Jedno zdanie o teście">
        </div>
        <div class="form-group">
            <label>Miniatura</label>
            <label class="a-plik"><i class="fa-solid fa-image"></i> Wybierz zdjęcie<input type="file" name="zdjecie" accept="image/*" required></label>
        </div>
        <div class="a-stopka-formularza">
            <a href="/admin/kursy" class="btn btn-light">Anuluj</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Utwórz test</button>
        </div>
    </form>
</div>
@endsection
