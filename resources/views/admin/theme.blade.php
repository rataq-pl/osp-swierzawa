@php
    $uzytkownik = request()->user();
    $superAdmin = $uzytkownik && $uzytkownik->role === 'super_admin';
    $noweZgloszenia = \App\Http\Controllers\Zgloszenia::nowych();
    $podstrony = [
        'historia' => 'Historia',
        'zarzad' => 'Zarząd',
        'wyposazenie' => 'Wyposażenie',
        'statut' => 'Statut',
        'jakosc-powietrza' => 'Jakość powietrza',
        'polityka-prywatnosci' => 'Polityka prywatności',
        'zbiorka-elektro-smieci-osp-swierzawa' => 'Elektro-śmieci',
        'wsparcie' => 'Wspieraj',
    ];
    $aktywny = fn (...$wzorce) => request()->is(...$wzorce) ? 'aktywny' : '';
@endphp
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@hasSection('tytul')@yield('tytul') · @endif Panel OSP Świerzawa</title>
    <link rel="icon" href="/assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" integrity="sha512-P5MgMn1jBN01asBgU0z60Qk4QxiXo86+wlFahKrsQf37c9cro517WzVSPPV1tDKzhku2iJ2FVgL67wG03SGnNA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">
    <link rel="stylesheet" href="/assets/css/admin.css?v={{ filemtime(public_path('assets/css/admin.css')) }}">
    @yield('style')
</head>
<body>
<aside class="a-side" id="menu">
    <a href="/admin" class="a-brand">
        <img src="/assets/images/favicon.png" alt="">
        <div><strong>OSP Świerzawa</strong><span>Panel administracyjny</span></div>
    </a>
    <nav class="a-nav">
        <a href="/admin" class="{{ $aktywny('admin') }}"><i class="fa-solid fa-gauge"></i> Pulpit</a>

        <div class="a-nav-label">Treści</div>
        <a href="/admin/blog" class="{{ $aktywny('admin/blog', 'admin/blog/edytuj/*', 'admin/blog/usun/*', 'admin/blog/video/*', 'admin/galeria/*') }}"><i class="fa-solid fa-newspaper"></i> Aktualności</a>
        <a href="/admin/blog/dodaj" class="{{ $aktywny('admin/blog/dodaj') }}"><i class="fa-solid fa-pen-to-square"></i> Nowy wpis</a>
        <details @if (request()->is('admin/podstrona/*')) open @endif>
            <summary><i class="fa-solid fa-file-lines"></i> Podstrony <i class="fa-solid fa-chevron-right a-strzalka"></i></summary>
            @foreach ($podstrony as $url => $nazwa)
                <a href="/admin/podstrona/{{ $url }}" class="{{ $aktywny('admin/podstrona/'.$url) }}">{{ $nazwa }}</a>
            @endforeach
        </details>
        <a href="/admin/dokumenty" class="{{ $aktywny('admin/dokumenty*') }}"><i class="fa-solid fa-folder-open"></i> Dokumenty</a>
        <a href="/admin/sponsorzy" class="{{ $aktywny('admin/sponsorzy*') }}"><i class="fa-solid fa-handshake"></i> Sponsorzy</a>
        <a href="/admin/kursy" class="{{ $aktywny('admin/kursy*') }}"><i class="fa-solid fa-clipboard-question"></i> Testy wiedzy</a>

        <div class="a-nav-label">Jednostka</div>
        <a href="/admin/zgloszenia" class="{{ $aktywny('admin/zgloszenia*') }}"><i class="fa-solid fa-user-plus"></i> Zgłoszenia do OSP @if ($noweZgloszenia)<span class="a-licznik">{{ $noweZgloszenia }}</span>@endif</a>
        <a href="/admin/przekierowania" class="{{ $aktywny('admin/przekierowania*') }}"><i class="fa-solid fa-envelope-open-text"></i> Przekierowania e-mail</a>

        <div class="a-nav-label">Konto</div>
        <a href="/admin/profile" class="{{ $aktywny('admin/profile') }}"><i class="fa-solid fa-key"></i> Profil i API</a>
        @if ($superAdmin)
            <a href="/admin/administratorzy" class="{{ $aktywny('admin/administratorzy*') }}"><i class="fa-solid fa-users-gear"></i> Administratorzy</a>
        @endif
    </nav>
    <div class="a-side-stopka">
        <a href="/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> osp-swierzawa.pl</a>
    </div>
</aside>
<div class="a-cien" onclick="document.body.classList.remove('menu-otwarte')"></div>

<div class="a-main">
    <header class="a-top">
        <button type="button" class="a-hamburger" aria-label="Menu" onclick="document.body.classList.toggle('menu-otwarte')"><i class="fa-solid fa-bars"></i></button>
        <div class="a-top-tytul">@yield('tytul', 'Panel administracyjny')</div>
        <div class="a-top-akcje">
            <a href="/" target="_blank" class="btn btn-light btn-sm d-none d-sm-inline-flex"><i class="fa-solid fa-globe"></i> Zobacz stronę</a>
            @if ($uzytkownik)
                <div class="dropdown">
                    <button type="button" class="a-uzytkownik" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="a-avatar">{{ mb_substr($uzytkownik->imie ?: $uzytkownik->name, 0, 1) }}</span>
                        <span class="a-uzytkownik-nazwa">{{ trim(($uzytkownik->imie ?? '').' '.($uzytkownik->nazwisko ?? '')) ?: $uzytkownik->name }}</span>
                        <i class="fa-solid fa-chevron-down" style="font-size:10px;color:var(--a-muted);"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="/admin/profile"><i class="fa-solid fa-user"></i> Profil i tokeny API</a>
                        <a class="dropdown-item" href="/admin/zmien-haslo"><i class="fa-solid fa-lock"></i> Zmień hasło</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="/admin/wyloguj"><i class="fa-solid fa-right-from-bracket text-danger"></i> Wyloguj</a>
                    </div>
                </div>
            @endif
        </div>
    </header>

    <main class="a-tresc">
        @yield('tresci')
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js" integrity="sha512-wV7Yj1alIZDqZFCUQJy85VN+qvEIly93fIQAN7iqDFCPEucLCeNFz4r35FCo9s6WrpdDQPi80xbljXB8Bjtvcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/lang/summernote-pl-PL.min.js"></script>
<script>
    $(function () {
        $('.edytor').summernote({lang: 'pl-PL', height: 380});
        // pole pliku: pokaż nazwy wybranych plików
        $(document).on('change', '.a-plik input[type=file]', function () {
            var nazwy = Array.prototype.map.call(this.files, function (f) { return f.name; });
            var etykieta = $(this).closest('.a-plik').find('.a-plik-nazwa');
            if (!etykieta.length) etykieta = $('<span class="a-plik-nazwa"></span>').appendTo($(this).closest('.a-plik'));
            etykieta.text(nazwy.length > 3 ? nazwy.length + ' plików wybranych' : nazwy.join(', '));
        });
    });
</script>
<script src="/js/heicUpload.js?v={{ filemtime(public_path('js/heicUpload.js')) }}"></script>
@yield('skrypty')
</body>
</html>
