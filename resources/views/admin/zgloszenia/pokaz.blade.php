@extends('admin.theme')
@section('tresci')
@php
    $Z = \App\Http\Controllers\Zgloszenia::class;
    $ur = \Carbon\Carbon::parse($z->data_urodzenia);
    $dane = [
        'Data urodzenia' => $ur->format('d.m.Y').' ('.$ur->age.' lat'.($ur->age < 18 ? ' – osoba niepełnoletnia' : '').')',
        'Miejscowość' => $z->miejscowosc,
        'Członkostwo' => $Z::CZLONKOSTWO[$z->czlonkostwo] ?? $z->czlonkostwo,
        'Zainteresowanie' => $Z::ZAINTERESOWANIE[$z->zainteresowanie] ?? $z->zainteresowanie,
        'Prawo jazdy kat. C' => $z->prawo_jazdy_c ? 'tak' : 'nie',
        'Zgłoszono' => \Carbon\Carbon::parse($z->created_at)->format('d.m.Y H:i'),
    ];
@endphp
<div class="starter-template" style="text-align:left;">
    <a href="/admin/zgloszenia" class="btn btn-link px-0 mb-2">&larr; Wszystkie zgłoszenia</a>

    @if (session('komunikat'))
        <div class="alert alert-success">{{ session('komunikat') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-1">{{ $z->imie }} {{ $z->nazwisko }}</h3>
                    <p class="mb-3">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $z->telefon) }}" class="btn btn-success btn-sm mr-1">Zadzwoń: {{ $z->telefon }}</a>
                        @if ($z->email)
                            <a href="mailto:{{ $z->email }}" class="btn btn-outline-primary btn-sm">{{ $z->email }}</a>
                        @endif
                    </p>
                    <table class="table table-sm mb-0">
                        @foreach ($dane as $etykieta => $wartosc)
                            <tr><th class="text-muted font-weight-normal" style="width:40%;">{{ $etykieta }}</th><td>{{ $wartosc }}</td></tr>
                        @endforeach
                    </table>
                    @if ($z->doswiadczenie)
                        <h6 class="mt-4 text-muted">Doświadczenie / dodatkowe informacje</h6>
                        <p class="mb-0" style="white-space:pre-line;">{{ $z->doswiadczenie }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <form method="POST" action="/admin/zgloszenia/{{ $z->id }}" class="card">
                @csrf
                <div class="card-body">
                    <h5 class="card-title">Obsługa zgłoszenia</h5>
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
                    <button type="submit" class="btn btn-primary">Zapisz</button>
                </div>
            </form>
            <form method="POST" action="/admin/zgloszenia/{{ $z->id }}/usun" class="mt-3 text-right" onsubmit="return confirm('Usunąć zgłoszenie i dane tej osoby na stałe?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Usuń zgłoszenie (RODO)</button>
            </form>
        </div>
    </div>
</div>
@endsection
