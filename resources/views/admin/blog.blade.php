@extends('admin.theme')
@section('tytul', 'Aktualności')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Aktualności</h1>
        <p>Ostatnie {{ count($wpisy) }} wpisów – od najnowszych.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/blog/dodaj" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nowy wpis</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        @if (count($wpisy) === 0)
            <div class="a-pusto"><i class="fa-regular fa-newspaper"></i>Nie ma jeszcze żadnych wpisów.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:90px;"></th>
                            <th>Tytuł</th>
                            <th>Kategoria</th>
                            <th class="text-right">Zarządzaj</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wpisy as $q)
                            <tr>
                                <td>@if ($q->zdjecie)<img src="{{ $q->zdjecie }}" alt="" class="a-miniatura" loading="lazy">@else<span class="a-miniatura"></span>@endif</td>
                                <td style="min-width:260px;">
                                    <a href="/admin/blog/edytuj/{{ $q->id }}" class="a-tytul-wiersza">{{ $q->tytul }}</a>
                                    <div class="small text-muted">#{{ $q->id }} · /b/{{ $q->url }}</div>
                                </td>
                                <td>@if ($q->kategoria && $q->kategoria !== '#')<span class="badge badge-secondary">{{ $q->kategoria }}</span>@else<span class="text-muted small">–</span>@endif</td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <a href="/b/{{ $q->url }}" target="_blank" class="btn btn-light btn-sm btn-ikona" title="Zobacz na stronie"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                        <a href="/admin/galeria/{{ $q->id }}" class="btn btn-light btn-sm" title="Galeria zdjęć"><i class="fa-solid fa-images"></i> Galeria</a>
                                        <a href="/admin/blog/video/{{ $q->id }}" class="btn btn-light btn-sm" title="Materiały wideo"><i class="fa-solid fa-video"></i> Wideo</a>
                                        <a href="/admin/blog/edytuj/{{ $q->id }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-pen"></i> Edytuj</a>
                                        <a href="/admin/blog/usun/{{ $q->id }}" class="btn btn-outline-danger btn-sm btn-ikona" title="Usuń wpis"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
