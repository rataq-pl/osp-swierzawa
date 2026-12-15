<?php

namespace App\Support;

/** Dane do wspierania jednostki - w jednym miejscu dla strony /wsparcie i okna "Jak nas wesprzeć". */
class Wsparcie
{
    // 1,5% podatku idzie przez Związek OSP RP (KRS), a cel szczegółowy kieruje środki do naszej jednostki
    public const KRS = '0000116212';
    public const KRS_CZYTELNY = '0000 116 212';
    public const CEL_SZCZEGOLOWY = 'OSP Świerzawa 59-540';

    public const BANK = 'Powiatowy Bank Spółdzielczy w Złotoryi (o. Świerzawa)';
    public const KONTO = '04865810190000011420000010';
    public const KONTO_CZYTELNE = '04 8658 1019 0000 0114 2000 0010';
    public const ODBIORCA = 'Ochotnicza Straż Pożarna w Świerzawie, ul. Złotoryjska 23A, 59-540 Świerzawa';
    public const TYTUL_PRZELEWU = 'Darowizna na cele statutowe OSP Świerzawa';

    public const WPIS_1_5 = '/b/wsparcie-osp-swierzawa-twoj-gest-moze-uratowac-zycie';
    public const WPIS_FANIMANI = '/b/wspieraj-osp-swierzawa-robiac-zakupy-online-program-fanimani-pl';
    public const FANIMANI = 'https://fanimani.pl';
}
