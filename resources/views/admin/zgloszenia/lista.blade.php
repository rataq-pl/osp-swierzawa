@extends('admin.theme')
@section('tytul', 'Zgłoszenia do OSP')
@section('tresci')
@php $Z = \App\Http\Controllers\Zgloszenia::class; @endphp
<div class="a-naglowek">
    <div>
        <h1>Zgłoszenia do OSP</h1>
        <p>Osoby, które wypełniły formularz „Dołącz do nas”.</p>
    </div>
    <div class="a-akcje">
        <a href="/b/{{ $Z::WPIS }}#zgloszenie" target="_blank" class="btn btn-light"><i class="fa-solid fa-arrow-up-right-from-square"></i> Formularz na stronie</a>
    </div>
</div>

@if (session('komunikat'))
    <div class="alert alert-success">{{ session('komunikat') }}</div>
@endif

<nav class="a-zakladki">
    <a href="/admin/zgloszenia" class="{{ !$status ? 'aktywna' : '' }}">Wszystkie <span class="badge badge-light">{{ $liczniki->sum() }}</span></a>
    @foreach ($Z::STATUSY as $klucz => [$nazwa, $kolor])
        <a href="/admin/zgloszenia?status={{ $klucz }}" class="{{ $status === $klucz ? 'aktywna' : '' }}">{{ $nazwa }} <span class="badge badge-{{ $kolor }}">{{ $liczniki[$klucz] ?? 0 }}</span></a>
    @endforeach
</nav>

<div class="card a-karta-tabela">
    <div class="card-body">
        @if ($zgloszenia->isEmpty())
            <div class="a-pusto"><i class="fa-regular fa-address-card"></i>Brak zgłoszeń{{ $status ? ' o tym statusie' : '' }}.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Osoba</th><th>Telefon</th><th>Miejscowość</th><th>Zainteresowanie</th><th>Status</th><th>Data</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($zgloszenia as $z)
                            @php [$nazwa, $kolor] = $Z::STATUSY[$z->status] ?? [$z->status, 'light']; @endphp
                            <tr>
                                <td>
                                    <a href="/admin/zgloszenia/{{ $z->id }}" class="a-tytul-wiersza">{{ $z->imie }} {{ $z->nazwisko }}</a>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($z->data_urodzenia)->age }} lat</div>
                                </td>
                                <td class="text-nowrap"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $z->telefon) }}"><i class="fa-solid fa-phone mr-1" style="font-size:12px;"></i>{{ $z->telefon }}</a></td>
                                <td>{{ $z->miejscowosc }}</td>
                                <td class="small" style="max-width:260px;">{{ $Z::ZAINTERESOWANIE[$z->zainteresowanie] ?? $z->zainteresowanie }}</td>
                                <td><span class="badge badge-{{ $kolor }}">{{ $nazwa }}</span></td>
                                <td class="small text-muted text-nowrap">{{ \Carbon\Carbon::parse($z->created_at)->format('d.m.Y H:i') }}</td>
                                <td><div class="a-akcje-wiersza"><a href="/admin/zgloszenia/{{ $z->id }}" class="btn btn-dark btn-sm">Otwórz</a></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@if ($zgloszenia->hasPages())
    <div class="mt-3">{{ $zgloszenia->links('pagination::bootstrap-4') }}</div>
@endif
@endsection
