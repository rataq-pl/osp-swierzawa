@extends('admin.theme')
@section('tytul', 'Nowy administrator')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/administratorzy" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Administratorzy</a>
        <h1>Nowy administrator</h1>
    </div>
</div>
{!! $komunikat !!}
<div class="card" style="max-width:760px;">
    <form action="/admin/administratorzy/dodaj" method="post" class="card-body">
        @csrf
        <div class="row">
            <div class="col-md-6 form-group">
                <label for="a-imie">Imię</label>
                <input id="a-imie" name="imie" type="text" class="form-control">
            </div>
            <div class="col-md-6 form-group">
                <label for="a-nazwisko">Nazwisko</label>
                <input id="a-nazwisko" name="nazwisko" type="text" class="form-control">
            </div>
            <div class="col-md-6 form-group">
                <label for="a-login">Login</label>
                <input id="a-login" name="name" type="text" class="form-control" autocomplete="off" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="a-email">E-mail</label>
                <input id="a-email" name="email" type="email" class="form-control" autocomplete="off" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="a-haslo">Hasło</label>
                <input id="a-haslo" name="password" type="password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="a-rola">Rola</label>
                <select id="a-rola" name="role" class="form-control">
                    <option value="admin">Administrator</option>
                    <option value="super_admin">Super administrator</option>
                </select>
                <small class="form-text">Super administrator może zarządzać innymi kontami.</small>
            </div>
        </div>
        <div class="a-stopka-formularza">
            <a href="/admin/administratorzy" class="btn btn-light">Anuluj</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Dodaj administratora</button>
        </div>
    </form>
</div>
@endsection
