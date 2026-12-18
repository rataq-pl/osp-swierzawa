<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;

/** Formularz zgłoszeniowy „Dołącz do OSP” + przegląd zgłoszeń w panelu. */
class Zgloszenia extends Controller
{
    public const WPIS = 'dolacz-do-osp-swierzawa-zostan-strazakiem-ratownikiem';

    public const ODBIORCY = ['biuro@osp-swierzawa.pl', 'naczelnik@osp-swierzawa.pl'];

    public const CZLONKOSTWO = [
        'nie' => 'Nie należę do OSP',
        'osp_swierzawa' => 'Jestem członkiem OSP Świerzawa',
        'inna_osp' => 'Jestem członkiem innej jednostki OSP',
        'mdp' => 'Należę do Młodzieżowej Drużyny Pożarniczej',
    ];

    public const ZAINTERESOWANIE = [
        'ratownik' => 'Udział w działaniach ratowniczych (szkolenie podstawowe)',
        'mdp' => 'Młodzieżowa Drużyna Pożarnicza (do 18 lat)',
        'wspierajacy' => 'Pomoc przy działalności jednostki (bez wyjazdów do akcji)',
    ];

    public const STATUSY = [
        'nowe' => ['Nowe', 'danger'],
        'kontakt' => ['W kontakcie', 'warning'],
        'przyjete' => ['Przyjęte', 'success'],
        'rezygnacja' => ['Rezygnacja', 'secondary'],
    ];

    public function zapisz(Request $request)
    {
        $powrot = '/b/'.self::WPIS.'#zgloszenie';

        // pułapka na boty - pole ukryte przed ludźmi
        if (filled($request->input('strona_www'))) {
            return redirect($powrot)->with('zgloszenieOk', true);
        }

        $dane = $request->validate([
            'imie' => 'required|string|max:60',
            'nazwisko' => 'required|string|max:80',
            'data_urodzenia' => 'required|date|before:-12 years|after:-80 years',
            'telefon' => ['required', 'string', 'max:30', 'regex:/^[0-9 +()\-]{9,}$/'],
            'email' => 'nullable|email|max:150',
            'miejscowosc' => 'required|string|max:100',
            'czlonkostwo' => 'required|in:'.implode(',', array_keys(self::CZLONKOSTWO)),
            'zainteresowanie' => 'required|in:'.implode(',', array_keys(self::ZAINTERESOWANIE)),
            'prawo_jazdy_c' => 'nullable|boolean',
            'doswiadczenie' => 'nullable|string|max:2000',
            'zgoda' => 'accepted',
        ], [
            'required' => 'To pole jest wymagane.',
            'data_urodzenia.before' => 'Do OSP można dołączyć od 12. roku życia (MDP).',
            'data_urodzenia.after' => 'Sprawdź datę urodzenia.',
            'date' => 'Podaj poprawną datę.',
            'telefon.regex' => 'Podaj poprawny numer telefonu.',
            'email' => 'Podaj poprawny adres e-mail.',
            'max' => 'Za długi tekst.',
            'in' => 'Wybierz jedną z opcji.',
            'zgoda.accepted' => 'Zgoda jest potrzebna, żebyśmy mogli się z Tobą skontaktować.',
        ]);

        if (!self::trybTestowy()) {
            $wynik = RecaptchaV3::verify($request->input('g-recaptcha-response'), 'zgloszenie');
            if ($wynik === false || $wynik < 0.5) {
                Log::info('Zgłoszenie naboru odrzucone przez reCAPTCHA', ['wynik' => $wynik, 'ip' => $request->ip(), 'ua' => $request->userAgent()]);
                return redirect($powrot)->withInput()->with('zgloszenieBlad',
                    'Zabezpieczenie antyspamowe odrzuciło formularz. Spróbuj ponownie albo napisz na biuro@osp-swierzawa.pl.');
            }
        }

        unset($dane['zgoda']);
        $dane['prawo_jazdy_c'] = $request->boolean('prawo_jazdy_c');
        $dane['ip'] = $request->ip();
        $dane['created_at'] = $dane['updated_at'] = now();
        $id = DB::table('zgloszenia_naboru')->insertGetId($dane);

        $this->powiadom($id, (object) $dane);

        return redirect($powrot)->with('zgloszenieOk', true);
    }

    private function powiadom(int $id, object $z): void
    {
        $wiek = \Carbon\Carbon::parse($z->data_urodzenia)->age;
        $wiersze = [
            'Imię i nazwisko' => $z->imie.' '.$z->nazwisko,
            'Wiek' => $wiek.' lat (ur. '.\Carbon\Carbon::parse($z->data_urodzenia)->format('d.m.Y').')',
            'Telefon' => $z->telefon,
            'E-mail' => $z->email ?: '–',
            'Miejscowość' => $z->miejscowosc,
            'Członkostwo' => self::CZLONKOSTWO[$z->czlonkostwo],
            'Interesuje go/ją' => self::ZAINTERESOWANIE[$z->zainteresowanie],
            'Prawo jazdy kat. C' => $z->prawo_jazdy_c ? 'tak' : 'nie',
        ];
        $tabela = '';
        foreach ($wiersze as $etykieta => $wartosc) {
            $tabela .= '<tr><td style="padding:6px 14px 6px 0;color:#6b7280;white-space:nowrap;">'.e($etykieta).'</td><td style="padding:6px 0;font-weight:600;">'.e($wartosc).'</td></tr>';
        }
        $doswiadczenie = $z->doswiadczenie
            ? '<p style="margin:18px 0 4px;color:#6b7280;">Doświadczenie / dodatkowe informacje:</p><p style="margin:0;">'.nl2br(e($z->doswiadczenie)).'</p>'
            : '';
        $link = url('/admin/zgloszenia/'.$id);

        $html = '<html><body style="margin:0;padding:24px;background:#f3f4f6;font-family:Arial,sans-serif;color:#111827;">'
            .'<div style="max-width:560px;margin:0 auto;background:#fff;border-radius:10px;padding:28px;">'
            .'<h2 style="margin:0 0 6px;color:#c8102e;">Nowe zgłoszenie do OSP Świerzawa</h2>'
            .'<p style="margin:0 0 18px;color:#6b7280;">Ktoś wypełnił formularz „Dołącz do nas” na osp-swierzawa.pl.</p>'
            .'<table style="border-collapse:collapse;font-size:15px;">'.$tabela.'</table>'.$doswiadczenie
            .'<p style="margin:24px 0 0;"><a href="'.e($link).'" style="display:inline-block;padding:11px 18px;background:#c8102e;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;">Otwórz zgłoszenie w panelu</a></p>'
            .'</div></body></html>';

        $temat = 'Nowe zgłoszenie do OSP: '.$z->imie.' '.$z->nazwisko;
        if (self::trybTestowy()) {
            file_put_contents(storage_path('logs/zgloszenie-test.html'), $html);
            Log::info('Zgłoszenie naboru #'.$id.' (tryb testowy) - mail nie wysłany do: '.implode(', ', self::ODBIORCY));

            return;
        }
        foreach (self::ODBIORCY as $adres) {
            if (!Mailing::mail($adres, $temat, $html)) {
                Log::warning('Zgłoszenie naboru #'.$id.': nie wysłano powiadomienia do '.$adres);
            }
        }
    }

    /** Tylko do testów lokalnych (ZGLOSZENIA_TEST=1): bez reCAPTCHA i bez wysyłki maili. */
    private static function trybTestowy(): bool
    {
        return app()->environment('local') && (bool) env('ZGLOSZENIA_TEST');
    }

    // ---------- panel ----------

    public function lista(Request $request)
    {
        $status = $request->query('status');
        $zgloszenia = DB::table('zgloszenia_naboru')
            ->when(isset(self::STATUSY[$status]), fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();
        $liczniki = DB::table('zgloszenia_naboru')->selectRaw('status, count(*) as ile')->groupBy('status')->pluck('ile', 'status');

        return view('admin.zgloszenia.lista', compact('zgloszenia', 'liczniki', 'status'));
    }

    public function pokaz(int $id)
    {
        $z = DB::table('zgloszenia_naboru')->find($id) ?? abort(404);

        return view('admin.zgloszenia.pokaz', ['z' => $z]);
    }

    public function aktualizuj(Request $request, int $id)
    {
        $dane = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(self::STATUSY)),
            'notatka' => 'nullable|string|max:5000',
        ]);
        DB::table('zgloszenia_naboru')->where('id', $id)->update($dane + ['updated_at' => now()]);

        return redirect('/admin/zgloszenia/'.$id)->with('komunikat', 'Zapisano zmiany.');
    }

    public function usun(int $id)
    {
        DB::table('zgloszenia_naboru')->where('id', $id)->delete();

        return redirect('/admin/zgloszenia')->with('komunikat', 'Zgłoszenie zostało usunięte.');
    }

    public static function nowych(): int
    {
        try {
            return DB::table('zgloszenia_naboru')->where('status', 'nowe')->count();
        } catch (\Throwable) {
            return 0; // tabela jeszcze nie utworzona (przed migracją)
        }
    }
}
