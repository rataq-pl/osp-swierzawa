{{-- Informacja o cookies. Do akceptacji rozmywa stronę; na polityce prywatności tylko pasek na dole, żeby dało się ją przeczytać. --}}
@if (!request()->cookie('osp_cookies'))
    @php $naPolityce = request()->is('polityka-prywatnosci'); @endphp
    <div class="osp-cookies {{ $naPolityce ? 'osp-cookies-pasek' : '' }}" id="ospCookies">
        @unless ($naPolityce)<div class="osp-cookies-tlo"></div>@endunless
        <div class="osp-cookies-okno" role="{{ $naPolityce ? 'region' : 'dialog' }}" @unless ($naPolityce) aria-modal="true" @endunless aria-labelledby="ospCookiesTytul">
            <span class="osp-cookies-ikona"><i class="fas fa-cookie-bite"></i></span>
            <div class="osp-cookies-tresc">
                <h2 id="ospCookiesTytul">Ta strona używa plików cookies</h2>
                <p>Korzystamy tylko z niezbędnych ciasteczek: utrzymują sesję i zabezpieczają formularze (w tym Google reCAPTCHA w formularzach kontaktu i naboru). Nie śledzimy Cię i nie wyświetlamy reklam. Szczegóły znajdziesz w <a href="/polityka-prywatnosci#cookies">polityce prywatności</a>.</p>
            </div>
            <div class="osp-cookies-przyciski">
                <button type="button" class="osp-btn osp-btn-red" id="ospCookiesOk">Akceptuję</button>
                @unless ($naPolityce)
                    <a href="/polityka-prywatnosci#cookies" class="osp-cookies-link">Polityka prywatności</a>
                @endunless
            </div>
        </div>
    </div>
    <script>
        (function () {
            var baner = document.getElementById('ospCookies');
            var przycisk = document.getElementById('ospCookiesOk');
            if (!baner.classList.contains('osp-cookies-pasek')) przycisk.focus({preventScroll: true});
            przycisk.addEventListener('click', function () {
                document.cookie = 'osp_cookies=1; max-age=' + (365 * 24 * 3600) + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
                baner.classList.add('osp-cookies-znika');
                setTimeout(function () { baner.remove(); }, 300);
                document.dispatchEvent(new Event('osp:cookies-zaakceptowane'));
            });
        })();
    </script>
@endif
