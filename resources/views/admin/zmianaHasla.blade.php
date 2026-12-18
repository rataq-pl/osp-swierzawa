@extends('admin.theme')
@section('tytul', 'Zmiana hasła')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Zmiana hasła</h1>
        <p>Po zmianie trzeba będzie zalogować się ponownie.</p>
    </div>
</div>
{!! $komunikat !!}
<div class="card" style="max-width:480px;">
    <form method="POST" class="card-body">
        @csrf
        <div class="form-group">
            <label for="h1">Nowe hasło</label>
            <input type="password" id="h1" name="haslo1" class="form-control" autocomplete="new-password" required>
        </div>
        <div class="form-group">
            <label for="h2">Powtórz hasło</label>
            <input type="password" id="h2" name="haslo2" class="form-control" autocomplete="new-password" required>
        </div>
        <div class="a-stopka-formularza">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-lock"></i> Zmień hasło</button>
        </div>
    </form>
</div>
@endsection
