@extends('admin.theme')
@section('tytul', 'Zgłoszenie: '.$z->imie.' '.$z->nazwisko)
@section('tresci')
@php
    $Z = \App\Http\Controllers\Zgloszenia::class;
    $ur = \Carbon\Carbon::parse($z->data_urodzenia);
    [$nazwaStatusu, $kolorStatusu] = $Z::STATUSY[$z->status] ?? [$z->status, 'light'];
    $dane = [
        'Data urodzenia' => $ur->format('d.m.Y').' ('.$ur->age.' lat'.($ur->age < 18 ? ' – osoba niepełnoletnia' : '').')',
        'Miejscowość' => $z->miejscowosc,
        'Członkostwo' => $Z::CZLONKOSTWO[$z->czlonkostwo] ?? $z->czlonkostwo,
        'Zainteresowanie' => $Z::ZAINTERESOWANIE[$z->zainteresowanie] ?? $z->zainteresowanie,
        'Prawo jazdy kat. C' => $z->prawo_jazdy_c ? 'tak' : 'nie',
        'Zgłoszono' => \Carbon\Carbon::parse($z->created_at)->format('d.m.Y H:i'),
    ];
@endphp
<div class="a-naglowek">
    <div>
        <a href="/admin/zgloszenia" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Wszystkie zgłoszenia</a>
        <h1>{{ $z->imie }} {{ $z->nazwisko }} <span class="badge badge-{{ $kolorStatusu }} align-middle" style="font-size:12px;">{{ $nazwaStatusu }}</span></h1>
    </div>
    <div class="a-akcje">
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $z->telefon) }}" class="btn btn-success"><i class="fa-solid fa-phone"></i> {{ $z->telefon }}</a>
        @if ($z->email)
            <a href="mailto:{{ $z->email }}" class="btn btn-light"><i class="fa-regular fa-envelope"></i> {{ $z->email }}</a>
        @endif
    </div>
</div>

@if (session('komunikat'))
    <div class="alert alert-success">{{ session('komunikat') }}</div>
@endif

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header"><h2>Dane z formularza</h2></div>
            <div class="card-body">
                <dl class="a-lista-danych">
                    @foreach ($dane as $etykieta => $wartosc)
                        <div><dt>{{ $etykieta }}</dt><dd>{{ $wartosc }}</dd></div>
                    @endforeach
                </dl>
                @if ($z->doswiadczenie)
                    <h3 class="a-sekcja-tytul mt-4">Doświadczenie / dodatkowe informacje</h3>
                    <p class="mb-0" style="white-space:pre-line;color:var(--a-ink);">{{ $z->doswiadczenie }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <form method="POST" action="/admin/zgloszenia/{{ $z->id }}" class="card">
            @csrf
            <div class="card-header"><h2>Obsługa zgłoszenia</h2></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        @foreach ($Z::STATUSY as $klucz => [$nazwa])
                            <option value="{{ $klucz }}" @selected($z->status === $klucz)>{{ $nazwa }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="notatka">Notatka wewnętrzna</label>
                    <textarea name="notatka" id="notatka" rows="6" class="form-control" placeholder="np. dzwoniłem 16.12, spotkanie w remizie w piątek">{{ $z->notatka }}</textarea>
                </div>
                <div class="a-stopka-formularza">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Zapisz</button>
                </div>
            </div>
        </form>
        <form method="POST" action="/admin/zgloszenia/{{ $z->id }}/usun" class="mt-3 text-right" onsubmit="return confirm('Usunąć zgłoszenie i dane tej osoby na stałe?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Usuń zgłoszenie (RODO)</button>
        </form>
    </div>
</div>
@endsection
