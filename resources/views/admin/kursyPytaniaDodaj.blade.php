@extends('admin.theme')
@section('tytul', 'Nowe pytanie')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/kursy/pytania/{{ request()->segment(5) }}" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Pytania testu</a>
        <h1>Nowe pytanie</h1>
    </div>
</div>
{!! $komunikat !!}
<div class="card" style="max-width:820px;">
    <form id="formularz" method="POST" enctype="multipart/form-data" autocomplete="off" class="card-body">
        @csrf
        <div class="form-group">
            <label>Pytanie</label>
            <input type="text" name="tytul" class="form-control" placeholder="np. Jaki jest numer alarmowy?">
        </div>
        <div class="form-group">
            <label>Wyjaśnienie <span class="text-muted font-weight-normal">(opcjonalnie)</span></label>
            <input type="text" name="wyjasnienie" class="form-control" placeholder="Dodatkowy opis, który wyjaśnia kontekst pytania">
        </div>
        <label>Odpowiedzi</label>
        <p class="form-text mt-0 mb-2">Przyciskiem <strong>OK</strong> oznacz prawidłową odpowiedź.</p>
        <div class="mozliwaOdpVal d-flex align-items-start mb-2" style="gap:8px;" id="odpVal0">
            <textarea name="odpowiedz1" rows="2" class="odpowiedzi form-control" data-count="0" placeholder="Wprowadź odpowiedź..."></textarea>
            <a class="btn btn-light oznaczWlasciwa" data-oznacz="0" onclick="oznaczWlasciwa(0)">OK</a>
        </div>
        <div id="inneOdpowiedzi"></div>
        <input type="hidden" name="ileOdpowiedzi" value="1" id="ileOdpowiedzi">
        <input type="hidden" name="odpowiedzi" value="" id="odpowiedzi">
        <input type="hidden" name="wlasciwa" value="" id="wlasciwa">
        <div class="a-stopka-formularza mt-3">
            <a id="zapisz" class="btn btn-primary text-white"><i class="fa-solid fa-check"></i> Zapisz pytanie</a>
        </div>
    </form>
</div>
@endsection
@section('skrypty')
<script src="/ad/rataqPL.js"></script>
@endsection
