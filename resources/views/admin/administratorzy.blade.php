@extends('admin.theme')
@section('tytul', 'Administratorzy')
@section('tresci')
<div class="a-naglowek">
    <div>
        <h1>Administratorzy</h1>
        <p>Osoby z dostępem do panelu.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/administratorzy/dodaj" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Dodaj administratora</a>
    </div>
</div>

{!! $komunikat !!}

<div class="card a-karta-tabela">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Osoba</th><th>Login</th><th>Rola</th><th>Dodano</th><th class="text-right">Akcje</th></tr></thead>
                <tbody>
                    @foreach ($administratorzy as $admin)
                        @php $chroniony = $admin->role === 'super_admin' || $admin->email === 'mateusz@rataq.pl' || in_array(strtolower($admin->name), ['rataq', 'mateusz']); @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center" style="gap:12px;">
                                    <span class="a-avatar" style="width:36px;height:36px;">{{ mb_substr($admin->imie ?: $admin->name, 0, 1) }}</span>
                                    <div>
                                        <div class="a-tytul-wiersza">{{ trim($admin->imie.' '.$admin->nazwisko) ?: $admin->name }}</div>
                                        <div class="small text-muted">{{ $admin->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $admin->name }}</td>
                            <td>
                                @if ($admin->role === 'super_admin')
                                    <span class="badge badge-danger">Super admin</span>
                                @else
                                    <span class="badge badge-secondary">Administrator</span>
                                @endif
                            </td>
                            <td class="text-muted small text-nowrap">{{ $admin->created_at ? \Carbon\Carbon::parse($admin->created_at)->format('d.m.Y') : '–' }}</td>
                            <td>
                                <div class="a-akcje-wiersza">
                                    @if ($chroniony)
                                        <span class="small text-muted"><i class="fa-solid fa-shield-halved mr-1"></i>Chroniony</span>
                                    @else
                                        <form method="POST" action="/admin/administratorzy/usun/{{ $admin->id }}" onsubmit="return confirm('Na pewno usunąć tego administratora?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Usuń</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
