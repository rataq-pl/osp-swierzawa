@php $w = \App\Support\Wsparcie::class; @endphp
<div id="wsparcieModal" class="osp-modal" role="dialog" aria-modal="true" aria-labelledby="wsparcieModalTytul" hidden>
    <div class="osp-modal-okno">
        <button type="button" class="osp-modal-zamknij" data-zamknij aria-label="Zamknij">&times;</button>
        <div class="osp-modal-glowa">
            <span class="osp-etykieta">Wesprzyj OSP Świerzawa</span>
            <h2 id="wsparcieModalTytul">Jak możesz nas wesprzeć?</h2>
            <p>Każda złotówka trafia na sprzęt, szkolenia i utrzymanie gotowości bojowej jednostki.</p>
        </div>

        <div class="osp-forma">
            <div class="osp-forma-ikona osp-forma-pit">1,5%</div>
            <div class="osp-forma-tresc">
                <h3>1,5% podatku w PIT – nic Cię to nie kosztuje</h3>
                <ol class="osp-kroki">
                    <li>W zeznaniu PIT (także w usłudze <b>Twój e-PIT</b>) znajdź część <b>„Wniosek o przekazanie 1,5% podatku należnego”</b>.</li>
                    <li>W polu <b>Numer KRS</b> wpisz numer poniżej.</li>
                    <li>W polu <b>Cel szczegółowy</b> wpisz <b>{{ $w::CEL_SZCZEGOLOWY }}</b> – dzięki temu pieniądze trafią do naszej jednostki.</li>
                </ol>
                <div class="osp-kopiuj-siatka">
                    @include('user.partials.kopiuj', ['etykieta' => 'Numer KRS', 'wartosc' => $w::KRS, 'pokaz' => $w::KRS_CZYTELNY])
                    @include('user.partials.kopiuj', ['etykieta' => 'Cel szczegółowy', 'wartosc' => $w::CEL_SZCZEGOLOWY])
                </div>
            </div>
        </div>

        <div class="osp-forma">
            <div class="osp-forma-ikona"><i class="fas fa-building-columns"></i></div>
            <div class="osp-forma-tresc">
                <h3>Darowizna przelewem</h3>
                <p>{{ $w::BANK }}</p>
                <div class="osp-kopiuj-siatka">
                    @include('user.partials.kopiuj', ['etykieta' => 'Numer konta', 'wartosc' => $w::KONTO, 'pokaz' => $w::KONTO_CZYTELNE])
                    @include('user.partials.kopiuj', ['etykieta' => 'Tytuł przelewu', 'wartosc' => $w::TYTUL_PRZELEWU])
                </div>
            </div>
        </div>

        <div class="osp-forma">
            <div class="osp-forma-ikona osp-forma-fanimani"><i class="fas fa-cart-shopping"></i></div>
            <div class="osp-forma-tresc">
                <h3>Zakupy online z FaniMani.pl</h3>
                <p>Kupujesz w internecie jak zwykle, a sklep przekazuje część kwoty na OSP Świerzawa – bez dodatkowych kosztów.</p>
                <a href="{{ $w::WPIS_FANIMANI }}" class="osp-wiecej">Jak to ustawić <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="osp-modal-stopka">
            <a href="/wsparcie" class="osp-btn osp-btn-red">Wszystkie formy wsparcia</a>
            <button type="button" class="osp-btn osp-btn-outline" data-zamknij>Zamknij</button>
        </div>
    </div>
</div>
