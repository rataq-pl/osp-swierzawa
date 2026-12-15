{{-- Wartość z przyciskiem kopiowania: $wartosc (kopiowana), $pokaz (wyświetlana), $etykieta --}}
<div class="osp-kopiuj">
    <span class="osp-kopiuj-etykieta">{{ $etykieta }}</span>
    <span class="osp-kopiuj-wiersz">
        <strong>{{ $pokaz ?? $wartosc }}</strong>
        <button type="button" class="osp-kopiuj-btn" data-kopiuj="{{ $wartosc }}" aria-label="Kopiuj: {{ $etykieta }}"><i class="far fa-copy"></i><span>Kopiuj</span></button>
    </span>
</div>
