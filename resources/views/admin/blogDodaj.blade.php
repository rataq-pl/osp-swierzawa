@extends('admin.theme')
@section('tytul', 'Nowy wpis')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/blog" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Aktualności</a>
        <h1>Nowy wpis</h1>
    </div>
</div>
{!! $komunikat !!}
@include('admin.partials.formularzWpisu', ['q' => null])
@endsection
