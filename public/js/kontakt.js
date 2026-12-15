// Walidacja formularza kontaktowego przed wysłaniem
(function () {
    var formularz = document.getElementById('formularzKonktaktowy');
    if (!formularz) return;

    function oznacz(pole, blad) {
        pole.closest('.osp-pole, .osp-zgoda').classList.toggle('osp-blad', blad);
        return !blad;
    }

    formularz.addEventListener('submit', function (e) {
        var imie = document.getElementById('imie');
        var email = document.getElementById('email');
        var tresc = document.getElementById('tresc');
        var zgoda = document.getElementById('zgoda');

        var ok = [
            oznacz(imie, imie.value.trim() === ''),
            oznacz(email, !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())),
            oznacz(tresc, tresc.value.trim() === ''),
            oznacz(zgoda, !zgoda.checked)
        ].every(Boolean);

        if (!ok) {
            e.preventDefault();
            var pierwszy = formularz.querySelector('.osp-blad input, .osp-blad textarea');
            if (pierwszy) pierwszy.focus();
            return;
        }
        var przycisk = document.getElementById('wysylka');
        przycisk.setAttribute('disabled', 'disabled');
        przycisk.textContent = 'Wysyłanie…';

        // token reCAPTCHA wygasa po 2 min - pobieramy świeży tuż przed wysłaniem
        var klucz = formularz.getAttribute('data-sitekey');
        var pole = formularz.querySelector('input[name="g-recaptcha-response"]');
        if (window.grecaptcha && klucz && pole && !formularz.dataset.tokenOk) {
            e.preventDefault();
            grecaptcha.ready(function () {
                grecaptcha.execute(klucz, {action: 'register'}).then(function (token) {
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
})();
