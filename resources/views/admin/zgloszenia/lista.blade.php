@extends('admin.theme')
@section('tresci')
@php $Z = \App\Http\Controllers\Zgloszenia::class; @endphp
<div class="starter-template" style="text-align:left;">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:12px;">
        <h3 class="title mb-0">Zgłoszenia do OSP</h3>
        <a href="/b/{{ $Z::WPIS }}#zgloszenie" target="_blank" class="btn btn-outline-secondary btn-sm">Zobacz formularz na stronie</a>
    </div>

    @if (session('komunikat'))
        <div class="alert alert-success">{{ session('komunikat') }}</div>
    @endif

    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link {{ !$status ? 'active' : '' }}" href="/admin/zgloszenia">Wszystkie <span class="badge badge-light">{{ $liczniki->sum() }}</span></a></li>
        @foreach ($Z::STATUSY as $klucz => [$nazwa, $kolor])
            <li class="nav-item"><a class="nav-link {{ $status === $klucz ? 'active' : '' }}" href="/admin/zgloszenia?status={{ $klucz }}">{{ $nazwa }} <span class="badge badge-{{ $kolor }}">{{ $liczniki[$klucz] ?? 0 }}</span></a></li>
        @endforeach
    </ul>

    @if ($zgloszenia->isEmpty())
        <div class="alert alert-light border">Brak zgłoszeń{{ $status ? ' o tym statusie' : '' }}.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-sm bg-white">
                <thead class="thead-light">
                    <tr><th>Data</th><th>Imię i nazwisko</th><th>Wiek</th><th>Telefon</th><th>Miejscowość</th><th>Zainteresowanie</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($zgloszenia as $z)
                        @php [$nazwa, $kolor] = $Z::STATUSY[$z->status] ?? [$z->status, 'light']; @endphp
                        <tr>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($z->created_at)->format('d.m.Y H:i') }}</td>
                            <td><a href="/admin/zgloszenia/{{ $z->id }}"><strong>{{ $z->imie }} {{ $z->nazwisko }}</strong></a></td>
                            <td>{{ \Carbon\Carbon::parse($z->data_urodzenia)->age }}</td>
                            <td class="text-nowrap"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $z->telefon) }}">{{ $z->telefon }}</a></td>
                            <td>{{ $z->miejscowosc }}</td>
                            <td class="small">{{ $Z::ZAINTERESOWANIE[$z->zainteresowanie] ?? $z->zainteresowanie }}</td>
                            <td><span class="badge badge-{{ $kolor }}">{{ $nazwa }}</span></td>
                            <td class="text-right"><a href="/admin/zgloszenia/{{ $z->id }}" class="btn btn-sm btn-outline-primary">Otwórz</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $zgloszenia->links('pagination::bootstrap-4') }}
    @endif
</div>
@endsection
