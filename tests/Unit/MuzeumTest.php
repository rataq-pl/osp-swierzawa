<?php

namespace Tests\Unit;

use App\Support\Historia;
use App\Support\Muzeum;
use PHPUnit\Framework\TestCase;

class MuzeumTest extends TestCase
{
    public function test_akapity_rozpoznaja_listy_podpisy_i_strony(): void
    {
        $bloki = Muzeum::akapity("{{strona:4}}\n\nPorządek obrad:\n1. Zagajenie.\n2. Wybór Zarządu.\n\nTekst\na) punkt\n\n{{strona:5}}\n\n- 1 szt. – Zegar.\n\n> Prezes: B. Moskwa\n> Sekretarz: Polański");

        $this->assertSame(['strona', 'p', 'ol', 'p', 'strona', 'ul', 'podpis'], array_column($bloki, 'typ'));
        $this->assertSame(['Zagajenie.', 'Wybór Zarządu.'], $bloki[2]['punkty']);
        $this->assertSame(4, $bloki[3]['strona']);
        $this->assertSame("Tekst\na) punkt", $bloki[3]['tekst']);
        $this->assertSame(5, $bloki[5]['strona']);
        $this->assertSame("Prezes: B. Moskwa\nSekretarz: Polański", $bloki[6]['tekst']);
    }

    public function test_data_slownie(): void
    {
        $this->assertSame('22 listopada 1945', Muzeum::dataSlownie('1945-11-22'));
        $this->assertSame('maja 1947', Muzeum::dataSlownie('1947-05'));
        $this->assertSame('1950', Muzeum::dataSlownie('1950'));
    }

    public function test_poczet_prezesow_z_tresci_podstrony(): void
    {
        $prezesi = Historia::prezesi('<p>Wstęp</p><p>Prezesi</p><p>1945 – 1947 Bolesław Moskwa – wyjechał</p><p>1947 – Jan Kowalski</p>');

        $this->assertSame([
            ['lata' => '1945–1947', 'osoba' => 'Bolesław Moskwa', 'uwaga' => 'wyjechał'],
            ['lata' => '1947–', 'osoba' => 'Jan Kowalski', 'uwaga' => null],
        ], $prezesi);
    }
}
