@extends('admin.theme')
@section('tytul', 'Edycja sponsora')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/sponsorzy" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Sponsorzy</a>
        <h1>{{ $sponsor->nazwa }}</h1>
    </div>
</div>
{!! session('komunikat') !!}
@include('admin.partials.formularzSponsora', ['akcja' => url()->current()])
@endsection
