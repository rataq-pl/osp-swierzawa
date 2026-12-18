@extends('admin.theme')
@section('tytul', 'Wideo wpisu')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/blog/edytuj/{{ $wpis->id }}" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Wróć do wpisu</a>
        <h1>Materiały wideo</h1>
        <p>{{ $wpis->tytul }}</p>
    </div>
</div>

{!! $info !!}

<div class="card mb-4">
    <form method="POST" enctype="multipart/form-data" class="card-body d-flex flex-wrap align-items-center" style="gap:14px;">
        @csrf
        <label class="a-plik flex-grow-1 mb-0"><i class="fa-solid fa-film"></i> Wybierz plik wideo (MP4)<input type="file" name="video" accept="video/*" required></label>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i> Dodaj materiał</button>
    </form>
</div>

<div class="card">
    <div class="card-header"><h2>Dodane materiały <span class="badge badge-secondary ml-1">{{ count($video) }}</span></h2></div>
    <div class="card-body">
        @if (count($video) === 0)
            <div class="a-pusto"><i class="fa-solid fa-video-slash"></i>Ten wpis nie ma jeszcze materiałów wideo.</div>
        @else
            <div class="a-galeria" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr));">
                @foreach ($video as $q)
                    <div class="a-galeria-element">
                        <video controls preload="metadata"><source src="{{ asset($q->url) }}" type="video/mp4"></video>
                        <a href="/admin/usunVideo/{{ $q->id }}" class="btn btn-danger btn-sm btn-ikona a-galeria-usun" title="Usuń materiał"><i class="fa-solid fa-trash"></i></a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
