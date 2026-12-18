@extends('admin.theme')
@section('tytul', 'Dodaj dokumenty')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/dokumenty" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Dokumenty</a>
        <h1>Dodaj dokumenty</h1>
    </div>
</div>
<div class="card" style="max-width:720px;">
    <form method="POST" enctype="multipart/form-data" autocomplete="off" class="card-body">
        @csrf
        <div class="form-group">
            <label for="d-nazwa">Nazwa</label>
            <input type="text" id="d-nazwa" name="nazwa" class="form-control" placeholder="np. Sprawozdanie finansowe 2026" required>
        </div>
        <div class="form-group">
            <label>Pliki</label>
            <label class="a-plik"><i class="fa-solid fa-file-arrow-up"></i> Wybierz pliki (można kilka naraz)<input type="file" name="dokumenty[]" multiple required></label>
        </div>
        <div class="form-group">
            <label for="d-opis">Opis</label>
            <textarea id="d-opis" name="opis" rows="4" class="form-control" placeholder="Krótko: czego dotyczą udostępniane dokumenty"></textarea>
        </div>
        <div class="a-stopka-formularza">
            <a href="/admin/dokumenty" class="btn btn-light">Anuluj</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Dodaj</button>
        </div>
    </form>
</div>
@endsection
