// Formularze z plikami: zdjęcia HEIC (iPhone) zamieniamy na JPG jeszcze przed wysłaniem,
// żeby na serwer trafiały wyłącznie pliki, które wyświetli każda przeglądarka.
(function () {
    var BIBLIOTEKA = '/assets/js/vendor/heic2any-0.0.4.min.js';
    var MARKI = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'mif1', 'msf1'];
    var biblioteka = null;
    var trwajace = 0;

    function zaladujBiblioteke() {
        if (!biblioteka) {
            biblioteka = new Promise(function (ok, blad) {
                var s = document.createElement('script');
                s.src = BIBLIOTEKA;
                s.onload = function () { ok(window.heic2any); };
                s.onerror = blad;
                document.head.appendChild(s);
            });
        }
        return biblioteka;
    }

    function jestHeic(plik) {
        return plik.slice(0, 12).arrayBuffer().then(function (bufor) {
            var t = String.fromCharCode.apply(null, new Uint8Array(bufor));
            return t.substr(4, 4) === 'ftyp' && MARKI.indexOf(t.substr(8, 4)) !== -1;
        });
    }

    function naJpg(plik) {
        return jestHeic(plik).then(function (heic) {
            if (!heic) return plik;
            return zaladujBiblioteke().then(function (heic2any) {
                return heic2any({blob: plik, toType: 'image/jpeg', quality: 0.88});
            }).then(function (jpg) {
                jpg = Array.isArray(jpg) ? jpg[0] : jpg;
                var nazwa = plik.name.replace(/\.(heic|heif|jpe?g)$/i, '') + '.jpg';
                return new File([jpg], nazwa, {type: 'image/jpeg', lastModified: Date.now()});
            });
        });
    }

    function komunikat(pole, tekst) {
        var el = pole.parentNode.querySelector('.heic-info');
        if (!el) {
            el = document.createElement('small');
            el.className = 'heic-info form-text text-muted';
            pole.parentNode.insertBefore(el, pole.nextSibling);
        }
        el.textContent = tekst;
    }

    document.addEventListener('change', function (e) {
        var pole = e.target;
        if (!pole || pole.type !== 'file' || !pole.files || !pole.files.length || pole.dataset.heicGotowe) return;
        if (typeof DataTransfer === 'undefined') return;
        var pliki = Array.prototype.slice.call(pole.files);

        trwajace++;
        komunikat(pole, 'Sprawdzanie zdjęć…');
        Promise.all(pliki.map(function (p) { return jestHeic(p); })).then(function (wyniki) {
            var ile = wyniki.filter(Boolean).length;
            if (!ile) return null;
            komunikat(pole, 'Konwersja zdjęć z iPhone (HEIC) do JPG: ' + ile + '…');
            return Promise.all(pliki.map(naJpg)).then(function (nowe) {
                var dt = new DataTransfer();
                nowe.forEach(function (p) { dt.items.add(p); });
                pole.dataset.heicGotowe = '1';
                pole.files = dt.files;
                delete pole.dataset.heicGotowe;
                return ile;
            });
        }).then(function (ile) {
            komunikat(pole, ile ? 'Zdjęcia HEIC przekonwertowane do JPG: ' + ile + '.' : '');
        }).catch(function () {
            komunikat(pole, 'Nie udało się przekonwertować zdjęć HEIC – zapisz je na telefonie jako JPG.');
        }).then(function () { trwajace--; });
    }, true);

    // nie wysyłaj formularza w trakcie konwersji
    document.addEventListener('submit', function (e) {
        if (trwajace > 0) {
            e.preventDefault();
            alert('Trwa konwersja zdjęć z iPhone do JPG – poczekaj chwilę i wyślij ponownie.');
        }
    }, true);
})();
