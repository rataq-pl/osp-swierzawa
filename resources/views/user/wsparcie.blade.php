@extends('user.theme')
@section('tresci')
    @php $w = \App\Support\Wsparcie::class; @endphp

    @include('user.partials.naglowekStrony', [
        'naglowek' => 'Wesprzyj OSP Świerzawa',
        'okruszki' => [['O nas', null], ['Wsparcie', null]],
        'opis' => 'Jesteśmy ochotnikami – sprzęt, szkolenia i utrzymanie gotowości do akcji w dużej mierze zawdzięczamy mieszkańcom i darczyńcom. Wybierz formę pomocy, która jest dla Ciebie najwygodniejsza.',
    ])

    <section class="osp-sekcja osp-szara" style="padding-bottom:40px">
        <div class="container">
            <div class="osp-wsp-wybor">
                <a href="#pit" class="osp-wsp-karta">
                    <span class="osp-forma-ikona osp-forma-pit">1,5%</span>
                    <strong>1,5% podatku</strong>
                    <span>Przy rozliczeniu PIT. Nic nie kosztuje – część podatku trafia do nas zamiast do budżetu.</span>
                    <em>Jak przekazać <i class="fas fa-arrow-down"></i></em>
                </a>
                <a href="#przelew" class="osp-wsp-karta">
                    <span class="osp-forma-ikona"><i class="fas fa-building-columns"></i></span>
                    <strong>Darowizna przelewem</strong>
                    <span>Jednorazowa lub stała wpłata na konto jednostki. Darowiznę możesz odliczyć w PIT.</span>
                    <em>Dane do przelewu <i class="fas fa-arrow-down"></i></em>
                </a>
                <a href="#fanimani" class="osp-wsp-karta">
                    <span class="osp-forma-ikona osp-forma-fanimani"><i class="fas fa-cart-shopping"></i></span>
                    <strong>Zakupy z FaniMani.pl</strong>
                    <span>Robisz zakupy w sieci jak zwykle, a sklep przekazuje nam część kwoty.</span>
                    <em>Jak zacząć <i class="fas fa-arrow-down"></i></em>
                </a>
            </div>
        </div>
    </section>

    <section class="osp-sekcja" id="pit">
        <div class="container">
            <div class="osp-wsp-blok">
                <div>
                    <span class="osp-etykieta">Rozliczenie roczne PIT</span>
                    <h2>Przekaż nam 1,5% podatku</h2>
                    <p class="osp-wsp-lead">To nie jest dodatkowy wydatek. Część podatku, który i tak zapłacisz, trafi do naszej jednostki zamiast do budżetu państwa. Możesz to zrobić w zeznaniu PIT-37, PIT-36, PIT-36L, PIT-28 lub PIT-38 – również w usłudze Twój e-PIT.</p>
                    <ol class="osp-kroki osp-kroki-duze">
                        <li>
                            <strong>Otwórz swoje zeznanie</strong>
                            <span>Zaloguj się do Twój e-PIT na podatki.gov.pl albo wypełnij formularz w programie lub na papierze.</span>
                        </li>
                        <li>
                            <strong>Znajdź część „Wniosek o przekazanie 1,5% podatku należnego”</strong>
                            <span>W Twój e-PIT znajdziesz ją przy edycji zeznania, w sekcji dotyczącej przekazania 1,5% podatku.</span>
                        </li>
                        <li>
                            <strong>Wpisz numer KRS: {{ $w::KRS_CZYTELNY }}</strong>
                            <span>To numer Związku Ochotniczych Straży Pożarnych RP, przez który 1,5% trafia do jednostek OSP.</span>
                        </li>
                        <li>
                            <strong>W polu „Cel szczegółowy” wpisz: {{ $w::CEL_SZCZEGOLOWY }}</strong>
                            <span>Ten dopisek jest najważniejszy – bez niego pieniądze nie trafią do naszej jednostki.</span>
                        </li>
                        <li>
                            <strong>Złóż zeznanie – gotowe!</strong>
                            <span>Możesz też zaznaczyć zgodę na przekazanie nam swoich danych, żebyśmy mogli podziękować.</span>
                        </li>
                    </ol>
                </div>
                <aside class="osp-wsp-panel">
                    <img src="/1-5_procent_podatku.jpg" alt="1,5% podatku" width="1600" height="754" loading="lazy">
                    <h3>Dane do wpisania w PIT</h3>
                    @include('user.partials.kopiuj', ['etykieta' => 'Numer KRS', 'wartosc' => $w::KRS, 'pokaz' => $w::KRS_CZYTELNY])
                    @include('user.partials.kopiuj', ['etykieta' => 'Cel szczegółowy', 'wartosc' => $w::CEL_SZCZEGOLOWY])
                    <p class="osp-wsp-uwaga"><i class="fas fa-circle-info"></i>Termin na złożenie zeznania za dany rok mija 30 kwietnia następnego roku.</p>
                    <a href="{{ $w::WPIS_1_5 }}" class="osp-wiecej">Dlaczego 1,5% ma znaczenie <i class="fas fa-arrow-right"></i></a>
                </aside>
            </div>
        </div>
    </section>

    <section class="osp-sekcja osp-szara" id="przelew">
        <div class="container">
            <div class="osp-wsp-blok">
                <div>
                    <span class="osp-etykieta">Darowizna</span>
                    <h2>Wesprzyj nas przelewem</h2>
                    <p class="osp-wsp-lead">Każda wpłata – jednorazowa lub stała, ustawiona jako zlecenie w banku – pomaga nam kupować sprzęt ratowniczy i szkolić strażaków.</p>
                    <ul class="osp-lista-check">
                        <li><i class="fas fa-circle-check"></i>Darowiznę na cele statutowe OSP możesz odliczyć od dochodu w rocznym zeznaniu PIT (ulga na darowizny, do 6% dochodu). Zachowaj potwierdzenie przelewu.</li>
                        <li><i class="fas fa-circle-check"></i>Firmy mogą odliczyć darowiznę od dochodu w zeznaniu CIT (do 10% dochodu) – w razie pytań napisz do nas.</li>
                        <li><i class="fas fa-circle-check"></i>Chcesz wesprzeć konkretny cel, np. zakup sprzętu albo MDP? Dopisz go w tytule przelewu.</li>
                    </ul>
                </div>
                <aside class="osp-wsp-panel">
                    <h3>Dane do przelewu</h3>
                    @include('user.partials.kopiuj', ['etykieta' => 'Odbiorca', 'wartosc' => $w::ODBIORCA])
                    @include('user.partials.kopiuj', ['etykieta' => 'Numer konta – '.$w::BANK, 'wartosc' => $w::KONTO, 'pokaz' => $w::KONTO_CZYTELNE])
                    @include('user.partials.kopiuj', ['etykieta' => 'Tytuł przelewu', 'wartosc' => $w::TYTUL_PRZELEWU])
                </aside>
            </div>
        </div>
    </section>

    <section class="osp-sekcja" id="fanimani">
        <div class="container">
            <div class="osp-wsp-blok">
                <div>
                    <span class="osp-etykieta">Bez dodatkowych kosztów</span>
                    <h2>Rób zakupy w sieci z FaniMani.pl</h2>
                    <p class="osp-wsp-lead">FaniMani.pl współpracuje z tysiącami sklepów internetowych. Gdy robisz w nich zakupy przez FaniMani, sklep przekazuje część kwoty na wybraną organizację – Ty płacisz tyle samo co zawsze.</p>
                    <ol class="osp-kroki osp-kroki-duze">
                        <li><strong>Załóż konto na FaniMani.pl</strong><span>Rejestracja jest bezpłatna.</span></li>
                        <li><strong>Wybierz OSP Świerzawa</strong><span>Wyszukaj naszą jednostkę i ustaw ją jako wspieraną organizację.</span></li>
                        <li><strong>Dodaj Przypominajkę do przeglądarki</strong><span>Sama przypomni o aktywacji darowizny, gdy wejdziesz do sklepu partnerskiego.</span></li>
                        <li><strong>Rób zakupy jak zwykle</strong><span>Część każdej transakcji trafi na konto naszej jednostki.</span></li>
                    </ol>
                    <div class="osp-przyciski" style="margin-top:26px">
                        <a href="{{ $w::FANIMANI }}" target="_blank" rel="noopener" class="osp-btn osp-btn-red">Przejdź do FaniMani.pl <i class="fas fa-arrow-up-right-from-square"></i></a>
                        <a href="{{ $w::WPIS_FANIMANI }}" class="osp-btn osp-btn-outline">Instrukcja krok po kroku</a>
                    </div>
                </div>
                <aside class="osp-wsp-panel osp-wsp-panel-foto">
                    <a href="{{ $w::WPIS_FANIMANI }}"><img src="/assets/images/osp.jpg" alt="Rób zakupy w sieci – wspieraj OSP Świerzawa z FaniMani.pl" width="1000" height="299" loading="lazy"></a>
                    <p>Masz problem z kontem lub dodatkiem do przeglądarki? <a href="/kontakt">Napisz do nas</a> – pomożemy.</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-sekcja-tl">
                <span class="osp-etykieta">Na co przeznaczamy wsparcie</span>
                <h2>Twoja pomoc wraca do mieszkańców</h2>
            </div>
            <div class="osp-fakty">
                <div class="osp-fakt"><span class="osp-fakt-ikona"><i class="fas fa-toolbox"></i></span><h3>Sprzęt ratowniczy</h3><p>Narzędzia, węże, aparaty ochrony dróg oddechowych i sprzęt medyczny, który decyduje o skuteczności akcji.</p></div>
                <div class="osp-fakt"><span class="osp-fakt-ikona"><i class="fas fa-helmet-safety"></i></span><h3>Ochrona strażaków</h3><p>Ubrania specjalne, hełmy i rękawice, które chronią ratowników podczas działań.</p></div>
                <div class="osp-fakt"><span class="osp-fakt-ikona"><i class="fas fa-graduation-cap"></i></span><h3>Szkolenia i MDP</h3><p>Kursy dla ratowników oraz zajęcia Młodzieżowej Drużyny Pożarniczej.</p></div>
                <div class="osp-fakt"><span class="osp-fakt-ikona"><i class="fas fa-truck-medical"></i></span><h3>Gotowość do akcji</h3><p>Naprawy i utrzymanie pojazdów oraz remizy – żebyśmy mogli wyjechać o każdej porze.</p></div>
            </div>
            <div class="osp-wsp-cta">
                <div>
                    <h3>Możesz pomóc także inaczej</h3>
                    <p>Wsparcie rzeczowe, pomoc przy wydarzeniach albo… dołączenie do nas jako strażak ochotnik.</p>
                </div>
                <div class="osp-przyciski">
                    <a href="/b/dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem" class="osp-btn osp-btn-red">Dołącz do OSP</a>
                    <a href="/kontakt" class="osp-btn osp-btn-ghost">Napisz do nas</a>
                </div>
            </div>
        </div>
    </section>
@endsection
