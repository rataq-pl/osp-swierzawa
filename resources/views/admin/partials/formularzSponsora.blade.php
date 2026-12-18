{{-- Formularz sponsora. $sponsor = rekord albo null przy dodawaniu, $akcja = URL formularza. --}}
@php
    $linki = [
        'www' => ['fa-solid fa-globe', 'Strona www', 'https://'],
        'facebook' => ['fa-brands fa-facebook', 'Facebook', 'https://facebook.com/...'],
        'instagram' => ['fa-brands fa-instagram', 'Instagram', 'https://instagram.com/...'],
        'tiktok' => ['fa-brands fa-tiktok', 'TikTok', 'https://tiktok.com/@...'],
        'twitter' => ['fa-brands fa-x-twitter', 'X / Twitter', 'https://x.com/...'],
        'youtube' => ['fa-brands fa-youtube', 'YouTube', 'https://youtube.com/...'],
    ];
@endphp
<form action="{{ $akcja }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="s-nazwa">Nazwa</label>
                        <input id="s-nazwa" name="nazwa" type="text" value="{{ $sponsor->nazwa ?? '' }}" class="form-control form-control-lg" placeholder="np. Firma Budowlana Kowalski" required>
                    </div>
                    <div class="form-group mb-0">
                        <label>Opis</label>
                        <textarea name="opis" class="edytor">{!! $sponsor->opis ?? '' !!}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card mb-4">
                <div class="card-header"><h2>Logo</h2></div>
                <div class="card-body">
                    @if ($sponsor && $sponsor->zdjecie)<img src="{{ asset($sponsor->zdjecie) }}" alt="" class="a-podglad-zdjecia" style="background:#fff;padding:8px;">@endif
                    <label class="a-plik"><i class="fa-solid fa-image"></i> {{ $sponsor ? 'Wybierz nowe logo' : 'Wybierz logo' }}<input type="file" name="zdjecie" accept="image/*" @unless ($sponsor) required @endunless></label>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h2>Linki</h2></div>
                <div class="card-body">
                    @foreach ($linki as $pole => [$ikona, $nazwa, $podpowiedz])
                        <div class="form-group {{ $loop->last ? 'mb-0' : '' }}">
                            <label for="s-{{ $pole }}"><i class="{{ $ikona }} mr-1 text-muted"></i> {{ $nazwa }}</label>
                            <input id="s-{{ $pole }}" name="{{ $pole }}" type="text" value="{{ $sponsor->$pole ?? '' }}" class="form-control form-control-sm" placeholder="{{ $podpowiedz }}">
                        </div>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fa-solid fa-check"></i> {{ $sponsor ? 'Zapisz zmiany' : 'Dodaj sponsora' }}</button>
        </div>
    </div>
</form>
