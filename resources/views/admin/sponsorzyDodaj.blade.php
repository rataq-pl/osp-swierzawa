@extends('admin.theme')
@section('tytul', 'Nowy sponsor')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/sponsorzy" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Sponsorzy</a>
        <h1>Nowy sponsor</h1>
    </div>
</div>
{!! $komunikat !!}
@include('admin.partials.formularzSponsora', ['sponsor' => null, 'akcja' => '/admin/sponsorzy/dodaj'])
@endsection
