@extends('admin.theme')
@section('tytul', 'Dokumenty')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Dokumenty</h1>
        <p>Pliki do pobrania udostępniane na stronie.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/dokumenty/dodaj" class="btn btn-primary"><i class="fa-solid fa-file-arrow-up"></i> Dodaj dokumenty</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        @if (count($dokumenty) === 0)
            <div class="a-pusto"><i class="fa-regular fa-folder-open"></i>Nie dodano jeszcze żadnych dokumentów.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Nazwa</th><th>Pliki</th><th class="text-right">Zarządzaj</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($dokumenty as $q)
                            <tr>
                                <td style="min-width:240px;">
                                    <div class="a-tytul-wiersza">{{ $q->nazwa }}</div>
                                    @if ($q->opis)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($q->opis, 140) }}</div>@endif
                                </td>
                                <td>
                                    <div class="a-pliki">
                                        @foreach (array_filter(explode(',', $q->dokumenty)) as $plik)
                                            @php $rozszerzenie = strtolower(pathinfo($plik, PATHINFO_EXTENSION)); @endphp
                                            <a href="{{ $plik }}" target="_blank" title="{{ basename($plik) }}">
                                                @if (isset($ikony[$rozszerzenie]))<img src="/assets/icons/{{ $ikony[$rozszerzenie] }}" alt="">@else<i class="fa-regular fa-file"></i>@endif
                                                {{ strtoupper($rozszerzenie) ?: 'plik' }}
                                            </a>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <a href="/admin/dokumenty/usun/{{ $q->id }}" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Usuń</a>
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
