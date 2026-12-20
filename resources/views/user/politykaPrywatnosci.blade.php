@extends('user.theme')
@section('tresci')
<section>
    <div class="gap black-layer opc8 overlap144">
        <div class="fixed-bg2" style="background-image: url(/miniatury/1920/upload/blog/cars-burning-scaled.jpg.webp); background-attachment:fixed;"></div>
        <div class="container">
            <div class="pg-tp-wrp">
                <h1 itemprop="headline">{{$tytul}}</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/" title="" itemprop="url">Start</a></li>
                    <li class="breadcrumb-item active">{{$q -> tytul}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<section>
    <style>
        figcaption{
            display:none !important;
        }
        figure.wp-block-image{
            display: block;
            float: left;
            width: 20%;
            margin-left:5px;
        }
    </style>
    <div class="gap">
        <div class="container">
            <div class="blog-detail-wrp">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-lg-12">
                        <div class="blog-detail">
                            <div class="event-detail-img brd-rd5">
                                <img src="{{\App\Support\Miniatura::url($q -> zdjecie, 1200)}}" alt="{{$q -> tytul}} - OSP Świerzawa" itemprop="image" style="width:100%;">
                            </div>
                            <div class="blog-detail-inf">
                                <h3 class="title" style="padding-top:2%;">{{$q -> tytul}}</h3>
                                <ul class="pst-mta">
                                </ul>
                            </div>
                            <div id="trescWpisu" class="blog-detail-desc" style="font-size: 16pt; padding: 10% 1%;" data-featherlight-gallery data-featherlight-filter="a">
                                {!!$q -> tresc!!}
                            </div>
                            <div id="cookies" class="osp-polityka-cookies">
                                <h3>Pliki cookies</h3>
                                <p>Pliki cookies (ciasteczka) to małe pliki tekstowe zapisywane w przeglądarce. Serwis osp-swierzawa.pl używa wyłącznie ciasteczek niezbędnych do działania strony – nie stosujemy narzędzi analitycznych, reklamowych ani śledzących.</p>
                                <table>
                                    <thead><tr><th>Nazwa</th><th>Do czego służy</th><th>Ważność</th></tr></thead>
                                    <tbody>
                                        <tr><td><code>{{ config('session.cookie') }}</code></td><td>Sesja – utrzymuje stan strony między kolejnymi odsłonami.</td><td>2 godziny</td></tr>
                                        <tr><td><code>XSRF-TOKEN</code></td><td>Zabezpieczenie formularzy przed podszywaniem się pod użytkownika (CSRF).</td><td>2 godziny</td></tr>
                                        <tr><td><code>osp_cookies</code></td><td>Zapamiętuje, że zapoznałeś(-aś) się z informacją o cookies.</td><td>1 rok</td></tr>
                                        <tr><td>Google reCAPTCHA</td><td>Ochrona formularza kontaktowego i formularza naboru przed spamem. Usługę dostarcza Google Ireland Ltd.; ciasteczka Google pojawiają się tylko na stronach z tymi formularzami.</td><td>wg zasad Google</td></tr>
                                    </tbody>
                                </table>
                                <p>Ustawienia cookies zmienisz w swojej przeglądarce – możesz je usunąć lub zablokować. Zablokowanie niezbędnych ciasteczek może uniemożliwić wysłanie formularzy. Więcej o tym, jak Google przetwarza dane: <a href="https://policies.google.com/privacy?hl=pl" target="_blank" rel="noopener">polityka prywatności Google</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection