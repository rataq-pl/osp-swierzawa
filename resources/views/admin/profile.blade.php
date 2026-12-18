@extends('admin.theme')
@section('tytul', 'Profil i API')
@section('tresci')
@php
    $uprawnienia = [
        'blog:read' => 'odczyt wpisów',
        'blog:create' => 'tworzenie wpisów',
        'blog:update' => 'edycja wpisów',
        'blog:delete' => 'usuwanie wpisów',
        '*' => 'pełne uprawnienia',
    ];
@endphp
<div class="a-naglowek">
    <div>
        <h1>Profil i API</h1>
        <p>Twoje konto oraz tokeny do integracji z zewnętrznymi narzędziami.</p>
    </div>
    <div class="a-akcje">
        <a href="/admin/zmien-haslo" class="btn btn-light"><i class="fa-solid fa-lock"></i> Zmień hasło</a>
    </div>
</div>

{!! $komunikat !!}

@if ($newToken)
    <div class="alert alert-warning">
        <h5>Twój nowy token API</h5>
        <p class="mb-2">Skopiuj go teraz – później nie będzie można go ponownie wyświetlić.</p>
        <div class="d-flex align-items-center" style="gap:8px;">
            <code class="a-token flex-grow-1" id="nowy-token">{{ $newToken }}</code>
            <button type="button" class="btn btn-dark btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('nowy-token').textContent).then(() => this.textContent = 'Skopiowano')"><i class="fa-regular fa-copy"></i> Kopiuj</button>
        </div>
    </div>
@endif

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header"><h2>Twoje dane</h2></div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4" style="gap:14px;">
                    <span class="a-avatar" style="width:52px;height:52px;font-size:20px;">{{ mb_substr($user->imie ?: $user->name, 0, 1) }}</span>
                    <div>
                        <div class="a-tytul-wiersza" style="font-size:17px;">{{ trim($user->imie.' '.$user->nazwisko) ?: $user->name }}</div>
                        @if ($user->role === 'super_admin')<span class="badge badge-danger">Super administrator</span>@else<span class="badge badge-secondary">Administrator</span>@endif
                    </div>
                </div>
                <dl class="a-lista-danych">
                    <div><dt>Login</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>E-mail</dt><dd>{{ $user->email }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header"><h2>Nowy token API</h2></div>
            <form action="/admin/profile/token" method="POST" class="card-body">
                @csrf
                <div class="form-group">
                    <label for="t-nazwa">Nazwa tokenu</label>
                    <input type="text" id="t-nazwa" name="token_name" class="form-control" placeholder="np. Integracja z Facebookiem" required>
                </div>
                <div class="form-group">
                    <label>Uprawnienia</label>
                    @foreach ($uprawnienia as $klucz => $opis)
                        <div class="custom-control custom-checkbox mb-1">
                            <input class="custom-control-input" type="checkbox" name="abilities[]" value="{{ $klucz }}" id="upr-{{ $loop->index }}">
                            <label class="custom-control-label" for="upr-{{ $loop->index }}"><code>{{ $klucz }}</code> – {{ $opis }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="a-stopka-formularza">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-key"></i> Generuj token</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card a-karta-tabela mb-4">
    <div class="card-header"><h2>Twoje tokeny API</h2></div>
    <div class="card-body">
        @if (count($tokens) === 0)
            <div class="a-pusto"><i class="fa-solid fa-key"></i>Nie masz jeszcze żadnych tokenów API.</div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Nazwa</th><th>Uprawnienia</th><th>Ostatnie użycie</th><th>Utworzono</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($tokens as $token)
                            <tr>
                                <td class="a-tytul-wiersza">{{ $token->name }}</td>
                                <td>@foreach (json_decode($token->abilities, true) ?? [] as $ability)<span class="badge badge-info mr-1">{{ $ability }}</span>@endforeach</td>
                                <td class="small text-muted text-nowrap">{{ $token->last_used_at ?? 'nigdy' }}</td>
                                <td class="small text-muted text-nowrap">{{ $token->created_at }}</td>
                                <td>
                                    <div class="a-akcje-wiersza">
                                        <form action="/admin/profile/token/revoke/{{ $token->id }}" method="POST" onsubmit="return confirm('Na pewno unieważnić ten token?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Unieważnij</button>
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

<div class="card">
    <div class="card-header"><h2>Jak korzystać z API</h2></div>
    <div class="card-body">
        <p>Endpointy są dostępne pod adresem <code>{{ url('/api/v1') }}</code>. Pełna dokumentacja: <a href="/API_PUBLISHER.md" target="_blank">API_PUBLISHER.md</a>.</p>
<pre class="a-kod"># Health check (publiczny)
curl {{ url('/api/v1/ping') }}

# Lista wpisów (token z blog:read)
curl -H "Authorization: Bearer TWOJ_TOKEN" {{ url('/api/v1/blog') }}

# Nowy wpis (token z blog:create)
curl -X POST {{ url('/api/v1/blog') }} \
  -H "Authorization: Bearer TWOJ_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"tytul":"Tytuł","tresc":"&lt;p&gt;Treść&lt;/p&gt;"}'</pre>
    </div>
</div>
@endsection
