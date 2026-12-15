@php
    $aktywny = '/'.request()->path();
    $menuONas = [
        ['Historia', '/historia'],
        ['Zarząd', '/zarzad'],
        ['Wyposażenie', '/wyposazenie'],
        ['Statut', '/statut'],
        ['Dokumenty', '/dokumenty'],
        ['Wsparcie', '/wsparcie'],
    ];
    $ostatnie = \Illuminate\Support\Facades\DB::table('aktualnosci')->select('tytul', 'url', 'zdjecie')->orderByDesc('id')->limit(4)->get();
@endphp
<aside class="osp-panel">
    @if (empty($bezMenu))
    <div class="osp-boks">
        <h4>O jednostce</h4>
        <ul class="osp-boks-menu">
            @foreach ($menuONas as $m)
                <li><a href="{{ $m[1] }}" class="{{ $aktywny === $m[1] ? 'aktywny' : '' }}">{{ $m[0] }}</a></li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="osp-boks">
        <h4>Najnowsze wpisy</h4>
        <ul class="osp-boks-wpisy">
            @foreach ($ostatnie as $w)
                <li><a href="/b/{{ $w->url }}"><img src="{{ \App\Support\Miniatura::url($w->zdjecie, 400) }}" alt="" loading="lazy" decoding="async"><span>{{ $w->tytul }}</span></a></li>
            @endforeach
        </ul>
    </div>
    <div class="osp-boks osp-boks-ciemny">
        <h4>Masz pytanie?</h4>
        <p>Napisz do nas – odpowiemy najszybciej, jak to możliwe. W nagłych wypadkach dzwoń pod numer alarmowy <strong style="color:#fff">112</strong>.</p>
        <a href="/kontakt" class="osp-btn osp-btn-red">Napisz do nas</a>
    </div>
</aside>
