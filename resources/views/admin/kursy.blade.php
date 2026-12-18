@extends('admin.theme')
@section('tytul', 'Testy wiedzy')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Testy wiedzy</h1>
        <p>Testy z pytaniami dostępne na stronie.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/kursy/dodaj" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nowy test</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        @if (count($kursy) === 0)
            <div class="a-pusto"><i class="fa-regular fa-clipboard"></i>Nie ma jeszcze żadnych testów.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th style="width:90px;"></th><th>Test</th><th class="text-right">Zarządzaj</th></tr></thead>
                    <tbody>
                        @foreach ($kursy as $q)
                            <tr>
                                <td>@if ($q->zdjecie)<img src="{{ $q->zdjecie }}" alt="" class="a-miniatura" loading="lazy">@else<span class="a-miniatura"></span>@endif</td>
                                <td>
                                    <div class="a-tytul-wiersza">{{ $q->tytul }}</div>
                                    @if ($q->opis)<div class="small text-muted">{{ $q->opis }}</div>@endif
                                </td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <a href="/admin/kursy/pytania/{{ $q->id }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-list-check"></i> Pytania</a>
                                        <a href="/admin/kursy/usun/{{ $q->id }}" class="btn btn-outline-danger btn-sm btn-ikona" title="Usuń test"><i class="fa-solid fa-trash"></i></a>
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
