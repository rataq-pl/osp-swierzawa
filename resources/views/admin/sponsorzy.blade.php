@extends('admin.theme')
@section('tytul', 'Sponsorzy')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Sponsorzy</h1>
        <p>Firmy i osoby wspierające jednostkę.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/sponsorzy/dodaj" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Dodaj sponsora</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        @if (count($sponsorzy) === 0)
            <div class="a-pusto"><i class="fa-regular fa-handshake"></i>Nie dodano jeszcze sponsorów.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th style="width:120px;">Logo</th><th>Sponsor</th><th class="text-right">Zarządzaj</th></tr></thead>
                    <tbody>
                        @foreach ($sponsorzy as $sponsor)
                            <tr>
                                <td><img src="{{ asset($sponsor->zdjecie) }}" alt="" class="a-miniatura" style="width:96px;object-fit:contain;background:#fff;border:1px solid var(--a-line);" loading="lazy"></td>
                                <td>
                                    <div class="a-tytul-wiersza">{{ $sponsor->nazwa }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($sponsor->opis), 150) }}</div>
                                </td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <a href="/admin/sponsorzy/edycja/{{ $sponsor->id }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-pen"></i> Edytuj</a>
                                        <form method="POST" action="/admin/sponsorzy/usun/{{ $sponsor->id }}" onsubmit="return confirm('Na pewno usunąć sponsora {{ addslashes($sponsor->nazwa) }}?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-ikona" title="Usuń"><i class="fa-solid fa-trash"></i></button>
                                        </form>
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
