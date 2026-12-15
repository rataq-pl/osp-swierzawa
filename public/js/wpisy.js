// "Pokaż starsze wpisy" na listach aktualności
(function () {
    var przycisk = document.getElementById('pokazWiecejWpisow');
    if (!przycisk) return;
    var etykieta = przycisk.innerHTML;

    przycisk.addEventListener('click', function () {
        var zaladowane = document.getElementsByClassName('wpisBlog').length;
        przycisk.setAttribute('disabled', 'disabled');
        przycisk.textContent = 'Wczytywanie…';

        $.ajax({
            type: 'POST',
            url: '/api/pobierzStarsze',
            data: {url: przycisk.getAttribute('data-src'), pomin: zaladowane, klucz: 'fsa53rasfa'},
            dataType: 'json'
        }).done(function (dane) {
            if (dane && dane.wynik) {
                $('#noweDodaj').before(dane.wynik);
            }
            var teraz = document.getElementsByClassName('wpisBlog').length;
            var wszystkich = parseInt((dane && dane.ileWszystkich) || przycisk.getAttribute('data-wszystkich'), 10);
            if (!dane || !dane.wynik || teraz >= wszystkich) {
                przycisk.parentNode.removeChild(przycisk);
                return;
            }
            przycisk.removeAttribute('disabled');
            przycisk.innerHTML = etykieta;
        }).fail(function () {
            przycisk.removeAttribute('disabled');
            przycisk.textContent = 'Spróbuj ponownie';
        });
    });
})();
