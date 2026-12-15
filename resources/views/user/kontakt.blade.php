@extends('user.theme')
@section('tresci')
    @include('user.partials.naglowekStrony', [
        'naglowek' => 'Kontakt',
        'okruszki' => [['Kontakt', null]],
        'opis' => 'Masz pytanie, chcesz dołączyć do jednostki lub umówić pokaz? Napisz do nas – odpowiemy najszybciej, jak to możliwe.',
    ])

    <section class="osp-sekcja osp-szara">
        <div class="container">
            <div class="osp-kontakt">
                @if (!empty($komunikat))
                    {!! $komunikat !!}
                @endif

                <div class="osp-kontakt-dane">
                    <div class="osp-kontakt-karta osp-alarm">
                        <span class="osp-akcja-ikona"><i class="fas fa-phone-volume"></i></span>
                        <div>
                            <h3>Sytuacja zagrożenia?</h3>
                            <p>Pożar, wypadek lub zagrożenie życia – dzwoń pod numer alarmowy <a href="tel:112" style="color:#fff"><strong>112</strong></a>.</p>
                        </div>
                    </div>
                    <div class="osp-kontakt-karta">
                        <span class="osp-akcja-ikona"><i class="fas fa-envelope"></i></span>
                        <div>
                            <h3>E-mail</h3>
                            <a href="mailto:biuro@osp-swierzawa.pl">biuro@osp-swierzawa.pl</a>
                        </div>
                    </div>
                    <div class="osp-kontakt-karta">
                        <span class="osp-akcja-ikona"><i class="fas fa-location-dot"></i></span>
                        <div>
                            <h3>Remiza OSP Świerzawa</h3>
                            <p>ul. Złotoryjska 23A<br>59-540 Świerzawa</p>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=OSP+%C5%9Awierzawa+Z%C5%82otoryjska+23A+59-540+%C5%9Awierzawa" target="_blank" rel="noopener" style="color:var(--osp-red);font-weight:600;font-size:14px;">Wyznacz trasę <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="osp-kontakt-karta">
                        <span class="osp-akcja-ikona"><i class="fas fa-share-nodes"></i></span>
                        <div>
                            <h3>Media społecznościowe</h3>
                            <div class="osp-social">
                                <a href="https://www.facebook.com/ospswierzawa" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/osp_swierzawa/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.tiktok.com/@jagoda2883" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="osp-formularz">
                    <h2>Napisz do nas</h2>
                    <p>Pola oznaczone <span style="color:var(--osp-red)">*</span> są wymagane.</p>
                    <form method="POST" id="formularzKonktaktowy" novalidate data-sitekey="{{ config('recaptchav3.sitekey') }}">
                        {!! RecaptchaV3::field('register') !!}
                        @csrf
                        <div class="osp-pola">
                            <div class="osp-pole">
                                <label for="imie">Imię i nazwisko <span style="color:var(--osp-red)">*</span></label>
                                <input id="imie" type="text" name="imie" autocomplete="name" required>
                                <span class="osp-komunikat-pola">Podaj imię.</span>
                            </div>
                            <div class="osp-pole">
                                <label for="email">E-mail <span style="color:var(--osp-red)">*</span></label>
                                <input id="email" type="email" name="email" autocomplete="email" required>
                                <span class="osp-komunikat-pola">Podaj poprawny adres e-mail.</span>
                            </div>
                            <div class="osp-pole osp-pelne">
                                <label for="telefon">Telefon <small>(opcjonalnie – jeśli wolisz, żebyśmy oddzwonili)</small></label>
                                <input id="telefon" type="tel" name="telefon" autocomplete="tel">
                            </div>
                            <div class="osp-pole osp-pelne">
                                <label for="tresc">Wiadomość <span style="color:var(--osp-red)">*</span></label>
                                <textarea id="tresc" name="tresc" required></textarea>
                                <span class="osp-komunikat-pola">Wpisz treść wiadomości.</span>
                            </div>
                        </div>
                        <label class="osp-zgoda" id="zgodaForm">
                            <input type="checkbox" id="zgoda">
                            <span>Wyrażam zgodę na przetwarzanie moich danych w celu odpowiedzi na wiadomość, zgodnie z <a href="/polityka-prywatnosci" target="_blank">polityką prywatności</a>. <span style="color:var(--osp-red)">*</span></span>
                        </label>
                        <div class="osp-formularz-stopka">
                            <small>Formularz jest chroniony przez reCAPTCHA.</small>
                            <button type="submit" id="wysylka" class="osp-btn osp-btn-red">Wyślij wiadomość <i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="osp-mapa">
                <iframe src="https://maps.google.com/maps?q=OSP%20%C5%9Awierzawa%2C%20Z%C5%82otoryjska%2023A%2C%2059-540%20%C5%9Awierzawa&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Mapa dojazdu do OSP Świerzawa"></iframe>
            </div>
        </div>
    </section>
    <script src="/js/kontakt.js?v=2"></script>
@endsection
