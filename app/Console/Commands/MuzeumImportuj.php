<?php

namespace App\Console\Commands;

use App\Support\Muzeum;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

// Zeskanowany PDF -> skany stron do wirtualnego muzeum (/historia) + szkielet pliku z opisem zbioru.
// Wymaga pdfimages (poppler) i magick (ImageMagick) - uruchamiać lokalnie, wynik wrzucić do repozytorium.
class MuzeumImportuj extends Command
{
    protected $signature = 'muzeum:importuj {pdf : ścieżka do zeskanowanego PDF} {zbior : nazwa zbioru, np. 1948-1950} {--tytul= : tytuł zbioru}';

    protected $description = 'Tnie zeskanowany PDF na strony do wirtualnego muzeum i zakłada plik zbioru';

    const SZEROKOSC = 2000;

    const SZEROKOSC_MINIATURY = 480;

    public function handle(): int
    {
        $pdf = $this->argument('pdf');
        $zbior = $this->argument('zbior');
        if (! is_file($pdf)) {
            $this->error("Nie ma pliku $pdf");

            return self::FAILURE;
        }
        if (! preg_match('/^[a-z0-9-]+$/', $zbior)) {
            $this->error('Nazwa zbioru: małe litery, cyfry i myślniki (np. 1948-1950)');

            return self::FAILURE;
        }

        $tmp = storage_path('app/muzeum-import-'.$zbior);
        File::deleteDirectory($tmp);
        File::ensureDirectoryExists($tmp);
        $cel = public_path('muzeum/'.$zbior);
        File::ensureDirectoryExists($cel.'/miniatury');

        // pdfimages wyciąga skany bez ponownej kompresji (pdftoppm renderowałby stronę od nowa)
        $this->uruchom(['pdfimages', '-j', $pdf, $tmp.'/s']);
        $skany = glob($tmp.'/s-*.{jpg,png,ppm,pbm}', GLOB_BRACE) ?: [];
        sort($skany);
        if (! $skany) {
            $this->error('W PDF nie znaleziono obrazów stron');

            return self::FAILURE;
        }

        $strony = [];
        foreach ($skany as $i => $skan) {
            $nazwa = sprintf('strona-%02d.webp', $i + 1);
            $this->uruchom(['magick', $skan, '-resize', self::SZEROKOSC.'x', '-quality', '80', $cel.'/'.$nazwa]);
            $this->uruchom(['magick', $skan, '-resize', self::SZEROKOSC_MINIATURY.'x', '-quality', '75', $cel.'/miniatury/'.$nazwa]);
            $strony[] = ['nr' => $i + 1, 'plik' => "/muzeum/$zbior/$nazwa", 'miniatura' => "/muzeum/$zbior/miniatury/$nazwa"];
            $this->line('Strona '.($i + 1).' gotowa');
        }
        File::deleteDirectory($tmp);

        $plik = Muzeum::katalog()."/$zbior.json";
        $dane = is_file($plik) ? json_decode(File::get($plik), true) : [
            'id' => $zbior,
            'tytul' => $this->option('tytul') ?: "Protokoły $zbior",
            'opis' => '',
            'protokoly' => [],
        ];
        $dane['strony'] = $strony;
        File::ensureDirectoryExists(Muzeum::katalog());
        File::put($plik, json_encode($dane, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");

        $this->info(count($strony)." stron w public/muzeum/$zbior, opis zbioru: resources/muzeum/$zbior.json");
        $this->line('Dopisz w nim protokoły: {"nr", "data": "RRRR-MM-DD", "tytul", "opis", "strony": [1, 2], "tekst"}');

        return self::SUCCESS;
    }

    private function uruchom(array $polecenie): void
    {
        $proces = new Process($polecenie);
        $proces->setTimeout(300);
        $proces->mustRun();
    }
}
