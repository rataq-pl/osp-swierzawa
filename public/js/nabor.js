// Formularz zgłoszeniowy naboru: walidacja w przeglądarce i świeży token reCAPTCHA przed wysłaniem
(function () {
    var formularz = document.getElementById('formularzNaboru');
    if (!formularz) return;

    function oznacz(pole, blad) {
        pole.closest('.osp-pole, .osp-zgoda').classList.toggle('osp-blad', blad);
        return !blad;
    }
    function puste(id) { return document.getElementById(id).value.trim() === ''; }

    formularz.addEventListener('submit', function (e) {
        var email = document.getElementById('n-email').value.trim();
        var telefon = document.getElementById('n-telefon').value.replace(/[^0-9]/g, '');
        var ok = [
            oznacz(document.getElementById('n-imie'), puste('n-imie')),
            oznacz(document.getElementById('n-nazwisko'), puste('n-nazwisko')),
            oznacz(document.getElementById('n-data'), puste('n-data')),
            oznacz(document.getElementById('n-miejscowosc'), puste('n-miejscowosc')),
            oznacz(document.getElementById('n-telefon'), telefon.length < 9),
            oznacz(document.getElementById('n-email'), email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)),
            oznacz(document.getElementById('n-zgoda'), !document.getElementById('n-zgoda').checked)
        ].every(Boolean);

        if (!ok) {
            e.preventDefault();
            var pierwszy = formularz.querySelector('.osp-blad input, .osp-blad textarea');
            if (pierwszy) pierwszy.focus();
            return;
        }
        var przycisk = document.getElementById('n-wyslij');
        przycisk.setAttribute('disabled', 'disabled');
        przycisk.textContent = 'Wysyłanie…';

        var klucz = formularz.getAttribute('data-sitekey');
        var pole = formularz.querySelector('input[name="g-recaptcha-response"]');
        if (window.grecaptcha && klucz && pole && !formularz.dataset.tokenOk) {
            e.preventDefault();
            grecaptcha.ready(function () {
                grecaptcha.execute(klucz, {action: 'zgloszenie'}).then(function (token) {
                    pole.value = token;
                    formularz.dataset.tokenOk = '1';
                    formularz.submit();
                });
            });
        }
    });

    formularz.addEventListener('input', function (e) {
        var kontener = e.target.closest('.osp-blad');
        if (kontener) kontener.classList.remove('osp-blad');
    });
    formularz.addEventListener('change', function (e) {
        var kontener = e.target.closest('.osp-blad');
        if (kontener) kontener.classList.remove('osp-blad');
    });
})();
