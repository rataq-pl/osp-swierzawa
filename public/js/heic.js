// Zdjęcia HEIC z iPhone'a zapisane jako ".jpg" - większość przeglądarek ich nie wyświetla.
// Gdy obrazek się nie załaduje: sprawdzamy nagłówek pliku, konwertujemy HEIC -> JPG w przeglądarce,
// pokazujemy wynik i odsyłamy go na serwer (/api/heic), żeby kolejni odwiedzający dostali już gotowy JPG.
(function () {
    var BIBLIOTEKA = '/assets/js/vendor/heic2any-0.0.4.min.js';
    var MARKI = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'mif1', 'msf1'];
    var wToku = {};          // oryginał -> Promise<url blob | null>
    var biblioteka = null;

    function oryginal(src) {
        var a = document.createElement('a');
        a.href = src;
        if (a.hostname !== location.hostname) return null;
        var m = a.pathname.match(/^\/miniatury\/\d+\/(upload\/.+)\.webp$/);
        if (m) return '/' + m[1];
        return /^\/upload\//.test(a.pathname) ? a.pathname : null;
    }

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

    function jestHeic(bufor) {
        var b = new Uint8Array(bufor, 0, 12);
        var tekst = String.fromCharCode.apply(null, b);
        return tekst.substr(4, 4) === 'ftyp' && MARKI.indexOf(tekst.substr(8, 4)) !== -1;
    }

    function konwertuj(sciezka) {
        if (wToku[sciezka]) return wToku[sciezka];
        wToku[sciezka] = fetch(sciezka, {credentials: 'same-origin'})
            .then(function (odp) { return odp.ok ? odp.blob() : null; })
            .then(function (blob) {
                if (!blob) return null;
                return blob.slice(0, 12).arrayBuffer().then(function (naglowek) {
                    if (!jestHeic(naglowek)) return null;
                    return zaladujBiblioteke().then(function (heic2any) {
                        return heic2any({blob: blob, toType: 'image/jpeg', quality: 0.88});
                    }).then(function (jpg) {
                        jpg = Array.isArray(jpg) ? jpg[0] : jpg;
                        wyslij(sciezka, jpg);
                        return URL.createObjectURL(jpg);
                    });
                });
            })
            .catch(function () { return null; });
        return wToku[sciezka];
    }

    function wyslij(sciezka, jpg) {
        var dane = new FormData();
        dane.append('sciezka', sciezka);
        dane.append('plik', jpg, 'konwersja.jpg');
        fetch('/api/heic', {method: 'POST', body: dane, credentials: 'same-origin'}).catch(function () {});
    }

    function napraw(img) {
        if (img.dataset.heic) return;
        var sciezka = oryginal(img.currentSrc || img.src);
        if (!sciezka) return;
        img.dataset.heic = '1';
        konwertuj(sciezka).then(function (url) {
            if (!url) return;
            img.removeAttribute('srcset');
            img.src = url;
            // link do powiększenia (galeria) prowadzi do tego samego zdjęcia - też podmieniamy
            var link = img.closest('a');
            if (link && link.href && oryginal(link.href) === sciezka) link.href = url;
        });
    }

    // błędy ładowania obrazków (zdarzenie error nie bąbelkuje - łapiemy w fazie przechwytywania)
    document.addEventListener('error', function (e) {
        if (e.target && e.target.tagName === 'IMG') napraw(e.target);
    }, true);

    // obrazki, które zdążyły się nie załadować przed uruchomieniem skryptu
    function sprawdzWszystkie() {
        document.querySelectorAll('img').forEach(function (img) {
            if (img.complete && img.naturalWidth === 0 && (img.currentSrc || img.src)) napraw(img);
        });
    }
    if (document.readyState === 'complete') sprawdzWszystkie();
    else window.addEventListener('load', sprawdzWszystkie);
})();
