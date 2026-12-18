@extends('admin.theme')
@section('tytul', 'Galeria wpisu')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/blog/edytuj/{{ $wpis->id }}" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Wróć do wpisu</a>
        <h1>Galeria zdjęć</h1>
        <p>{{ $wpis->tytul }}</p>
    </div>
</div>

{!! $komunikat !!}

<div class="card mb-4">
    <form method="POST" enctype="multipart/form-data" class="card-body d-flex flex-wrap align-items-center" style="gap:14px;">
        @csrf
        <label class="a-plik flex-grow-1 mb-0"><i class="fa-solid fa-images"></i> Wybierz zdjęcia do dodania<input type="file" name="zdjecia[]" accept="image/*" multiple required></label>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i> Wgraj</button>
    </form>
</div>

<div class="card">
    <div class="card-header"><h2>Zdjęcia w galerii <span class="badge badge-secondary ml-1">{{ count($zdjecia) }}</span></h2></div>
    <div class="card-body">
        @if (count($zdjecia) === 0)
            <div class="a-pusto"><i class="fa-regular fa-images"></i>Galeria jest pusta.</div>
        @else
            <div class="a-galeria">
                @foreach ($zdjecia as $q)
                    <div class="a-galeria-element">
                        <a href="{{ $q->url }}" target="_blank"><img src="{{ $q->url }}" alt="" loading="lazy"></a>
                        <a href="/admin/galeria/usunFote/{{ $q->id }}" class="btn btn-danger btn-sm btn-ikona a-galeria-usun" title="Usuń zdjęcie" onclick="return confirm('Usunąć to zdjęcie z galerii?');"><i class="fa-solid fa-trash"></i></a>
                        @if ($q->tytul)<div class="a-galeria-podpis">{{ $q->tytul }}</div>@endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
