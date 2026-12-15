@php
    $blad = fn ($pole) => $errors->has($pole) ? ' osp-blad' : '';
@endphp
<div class="osp-formularz osp-nabor-formularz" id="zgloszenie">
    <span class="osp-nabor-etykieta"><i class="fas fa-fire-extinguisher"></i> Formularz zgłoszeniowy</span>
    <h2>Zgłoś się do OSP Świerzawa</h2>

    @if (session('zgloszenieOk'))
        <div class="osp-alert" role="status">
            <h3>Dziękujemy – zgłoszenie dotarło!</h3>
            <p>Naczelnik lub ktoś z zarządu jednostki zadzwoni do Ciebie w ciągu kilku dni i umówi się na spotkanie w remizie.</p>
        </div>
    @else
        <p>Zostaw podstawowe dane – oddzwonimy, opowiemy o jednostce i pomożemy z formalnościami. Pola oznaczone <span style="color:var(--osp-red)">*</span> są wymagane.</p>

        @if (session('zgloszenieBlad'))
            <div class="osp-alert osp-alert-blad" role="alert" style="margin-bottom:20px;"><p>{{ session('zgloszenieBlad') }}</p></div>
        @elseif ($errors->any())
            <div class="osp-alert osp-alert-blad" role="alert" style="margin-bottom:20px;"><p>Popraw zaznaczone pola i wyślij formularz ponownie.</p></div>
        @endif

        <form method="POST" action="/dolacz#zgloszenie" id="formularzNaboru" novalidate data-sitekey="{{ config('recaptchav3.sitekey') }}">
            {!! RecaptchaV3::field('zgloszenie') !!}
            @csrf
            <div class="osp-pole-ukryte" aria-hidden="true">
                <label for="strona_www">Strona www</label>
                <input id="strona_www" type="text" name="strona_www" tabindex="-1" autocomplete="off">
            </div>
            <div class="osp-pola">
                <div class="osp-pole{{ $blad('imie') }}">
                    <label for="n-imie">Imię <span style="color:var(--osp-red)">*</span></label>
                    <input id="n-imie" type="text" name="imie" value="{{ old('imie') }}" autocomplete="given-name" maxlength="60" required>
                    <span class="osp-komunikat-pola">{{ $errors->first('imie') ?: 'Podaj imię.' }}</span>
                </div>
                <div class="osp-pole{{ $blad('nazwisko') }}">
                    <label for="n-nazwisko">Nazwisko <span style="color:var(--osp-red)">*</span></label>
                    <input id="n-nazwisko" type="text" name="nazwisko" value="{{ old('nazwisko') }}" autocomplete="family-name" maxlength="80" required>
                    <span class="osp-komunikat-pola">{{ $errors->first('nazwisko') ?: 'Podaj nazwisko.' }}</span>
                </div>
                <div class="osp-pole{{ $blad('data_urodzenia') }}">
                    <label for="n-data">Data urodzenia <span style="color:var(--osp-red)">*</span></label>
                    <input id="n-data" type="date" name="data_urodzenia" value="{{ old('data_urodzenia') }}" autocomplete="bday" max="{{ now()->subYears(12)->format('Y-m-d') }}" required>
                    <span class="osp-komunikat-pola">{{ $errors->first('data_urodzenia') ?: 'Podaj datę urodzenia.' }}</span>
                </div>
                <div class="osp-pole{{ $blad('miejscowosc') }}">
                    <label for="n-miejscowosc">Miejscowość <span style="color:var(--osp-red)">*</span></label>
                    <input id="n-miejscowosc" type="text" name="miejscowosc" value="{{ old('miejscowosc') }}" autocomplete="address-level2" maxlength="100" required>
                    <span class="osp-komunikat-pola">{{ $errors->first('miejscowosc') ?: 'Podaj miejscowość.' }}</span>
                </div>
                <div class="osp-pole{{ $blad('telefon') }}">
                    <label for="n-telefon">Telefon <span style="color:var(--osp-red)">*</span></label>
                    <input id="n-telefon" type="tel" name="telefon" value="{{ old('telefon') }}" autocomplete="tel" maxlength="30" required>
                    <span class="osp-komunikat-pola">{{ $errors->first('telefon') ?: 'Podaj numer telefonu.' }}</span>
                </div>
                <div class="osp-pole{{ $blad('email') }}">
                    <label for="n-email">E-mail <small>(opcjonalnie)</small></label>
                    <input id="n-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="150">
                    <span class="osp-komunikat-pola">{{ $errors->first('email') ?: 'Podaj poprawny adres e-mail.' }}</span>
                </div>
                <fieldset class="osp-pole osp-pelne{{ $blad('czlonkostwo') }}">
                    <legend>Czy należysz już do OSP? <span style="color:var(--osp-red)">*</span></legend>
                    <div class="osp-wybor osp-wybor-2">
                        @foreach (\App\Http\Controllers\Zgloszenia::CZLONKOSTWO as $klucz => $opis)
                            <label><input type="radio" name="czlonkostwo" value="{{ $klucz }}" @checked(old('czlonkostwo', 'nie') === $klucz)> <span>{{ $opis }}</span></label>
                        @endforeach
                    </div>
                    <span class="osp-komunikat-pola">{{ $errors->first('czlonkostwo') }}</span>
                </fieldset>
                <fieldset class="osp-pole osp-pelne{{ $blad('zainteresowanie') }}">
                    <legend>Co Cię interesuje? <span style="color:var(--osp-red)">*</span></legend>
                    <div class="osp-wybor">
                        @foreach (\App\Http\Controllers\Zgloszenia::ZAINTERESOWANIE as $klucz => $opis)
                            <label><input type="radio" name="zainteresowanie" value="{{ $klucz }}" @checked(old('zainteresowanie', 'ratownik') === $klucz)> <span>{{ $opis }}</span></label>
                        @endforeach
                    </div>
                    <span class="osp-komunikat-pola">{{ $errors->first('zainteresowanie') }}</span>
                </fieldset>
                <div class="osp-pole osp-pelne">
                    <label class="osp-wybor-pojedynczy"><input type="checkbox" name="prawo_jazdy_c" value="1" @checked(old('prawo_jazdy_c'))> <span>Mam prawo jazdy kategorii C</span></label>
                </div>
                <div class="osp-pole osp-pelne{{ $blad('doswiadczenie') }}">
                    <label for="n-doswiadczenie">Doświadczenie, kursy, pytania <small>(opcjonalnie – np. pierwsza pomoc, zawód, kiedy najlepiej dzwonić)</small></label>
                    <textarea id="n-doswiadczenie" name="doswiadczenie" maxlength="2000" style="min-height:120px;">{{ old('doswiadczenie') }}</textarea>
                    <span class="osp-komunikat-pola">{{ $errors->first('doswiadczenie') }}</span>
                </div>
            </div>
            <label class="osp-zgoda{{ $blad('zgoda') }}">
                <input type="checkbox" name="zgoda" value="1" id="n-zgoda" @checked(old('zgoda'))>
                <span>Wyrażam zgodę na przetwarzanie moich danych przez OSP Świerzawa w celu kontaktu w sprawie wstąpienia do jednostki, zgodnie z <a href="/polityka-prywatnosci" target="_blank">polityką prywatności</a>. <span style="color:var(--osp-red)">*</span>
                <small class="osp-zgoda-dopisek">Osoby niepełnoletnie – prosimy o wypełnienie formularza razem z rodzicem lub opiekunem.</small></span>
            </label>
            <div class="osp-formularz-stopka">
                <small>Formularz jest chroniony przez reCAPTCHA.</small>
                <button type="submit" class="osp-btn osp-btn-red" id="n-wyslij">Wyślij zgłoszenie <i class="fas fa-paper-plane"></i></button>
            </div>
        </form>
    @endif
</div>
