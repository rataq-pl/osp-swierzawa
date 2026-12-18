<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Logowanie · Panel OSP Świerzawa</title>
    <link rel="icon" href="/assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" integrity="sha512-P5MgMn1jBN01asBgU0z60Qk4QxiXo86+wlFahKrsQf37c9cro517WzVSPPV1tDKzhku2iJ2FVgL67wG03SGnNA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/assets/css/admin.css?v={{ filemtime(public_path('assets/css/admin.css')) }}">
</head>
<body>
<div class="a-logowanie">
    <div class="a-logowanie-grafika">
        <div>
            <h2>Ochotnicza Straż Pożarna w Świerzawie</h2>
            <p>Panel do zarządzania treściami strony osp-swierzawa.pl – aktualności, dokumenty, sponsorzy i zgłoszenia.</p>
        </div>
    </div>
    <div class="a-logowanie-formularz">
        <form method="POST">
            @csrf
            <img src="/assets/images/favicon.png" alt="OSP Świerzawa">
            <h1>Zaloguj się</h1>
            <p class="text-muted mb-4">Podaj login i hasło administratora.</p>

            {!! $komunikat !!}

            <div class="form-group">
                <label for="login">Login</label>
                <div class="a-pole-ikona">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="login" name="login" class="form-control" autocomplete="username" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label for="haslo">Hasło</label>
                <div class="a-pole-ikona">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="haslo" name="haslo" class="form-control" autocomplete="current-password" required>
                </div>
            </div>
            <button class="btn btn-primary btn-lg btn-block mt-4" type="submit">Zaloguj się <i class="fa-solid fa-arrow-right"></i></button>
            <p class="text-muted small text-center mt-4 mb-0"><a href="/" class="text-muted">← Wróć na osp-swierzawa.pl</a></p>
        </form>
    </div>
</div>
</body>
</html>
