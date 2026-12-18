@extends('admin.theme')
@section('tytul', 'Edycja wpisu')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/blog" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Aktualności</a>
        <h1>Edycja wpisu</h1>
    </div>
    <div class="a-akcje">
        <a href="/admin/galeria/{{ $q->id }}" class="btn btn-light"><i class="fa-solid fa-images"></i> Galeria</a>
        <a href="/admin/blog/video/{{ $q->id }}" class="btn btn-light"><i class="fa-solid fa-video"></i> Wideo</a>
        <a href="/admin/blog/usun/{{ $q->id }}" class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i> Usuń</a>
    </div>
</div>
{!! $komunikat !!}
@include('admin.partials.formularzWpisu', ['q' => $q])
@endsection
