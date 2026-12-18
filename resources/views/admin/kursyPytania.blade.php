@extends('admin.theme')
@section('tytul', 'Pytania testu')
@section('tresci')
<div class="a-naglowek">
    <div>
        <a href="/admin/kursy" class="a-wstecz"><i class="fa-solid fa-arrow-left"></i> Testy wiedzy</a>
        <h1>Pytania testu</h1>
    </div>
    <div class="a-akcje">
        <a href="/admin/kursy/pytania/dodaj/{{ request()->segment(4) }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Dodaj pytanie</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        @if (count($pytania) === 0)
            <div class="a-pusto"><i class="fa-regular fa-circle-question"></i>Ten test nie ma jeszcze pytań.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>Pytanie</th><th>Prawidłowa</th><th class="text-right">Zarządzaj</th></tr></thead>
                    <tbody>
                        @foreach ($pytania as $q)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="a-tytul-wiersza">{{ $q->pytanie }}</div>
                                    @if ($q->wyjasnienie)<div class="small text-muted">{!! $q->wyjasnienie !!}</div>@endif
                                </td>
                                <td><span class="badge badge-success">{{ $q->prawidlowa }}</span></td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <a href="/admin/kursy/pytania/usun/{{ $q->id }}" class="btn btn-outline-danger btn-sm btn-ikona" title="Usuń pytanie"><i class="fa-solid fa-trash"></i></a>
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
