<?php

namespace Tests\Unit;

use App\Support\Telephone;
use PHPUnit\Framework\TestCase;

/**
 * Indicatif pays + numéro : composition, découpage, et relecture des
 * numéros enregistrés avant la liste des pays (sans indicatif).
 */
class TelephoneTest extends TestCase
{
    public function test_composer_garde_le_zero_ivoirien_et_retire_le_zero_francais(): void
    {
        $this->assertSame('+225 07 58 78 30 93', Telephone::composer('225', '07 58 78 30 93'));
        $this->assertSame('+33 6 12 34 56 78', Telephone::composer('33', '06 12 34 56 78'));
        $this->assertSame('+1 555 123 4567', Telephone::composer('1', '555 123 4567'));
    }

    public function test_un_numero_tape_avec_son_indicatif_l_emporte_sur_la_liste(): void
    {
        $this->assertSame('+33 6 12 34 56 78', Telephone::composer('225', '+33 6 12 34 56 78'));
        $this->assertSame('+41 79 123 45 67', Telephone::composer('225', '0041 79 123 45 67'));
        // Indicatif ivoirien retapé sans « + » : pas de doublon.
        $this->assertSame('+225 07 58 78 30 93', Telephone::composer('225', '225 07 58 78 30 93'));
    }

    public function test_composer_retombe_sur_225_et_ignore_un_numero_vide(): void
    {
        $this->assertSame('+225 0758783093', Telephone::composer(null, '0758783093'));
        $this->assertSame('+225 0758783093', Telephone::composer('abc', '0758783093'));
        $this->assertNull(Telephone::composer('33', '   '));
        $this->assertNull(Telephone::composer('225', null));
    }

    public function test_decouper_relit_les_nouveaux_et_les_anciens_numeros(): void
    {
        $this->assertSame(['indicatif' => '225', 'numero' => '07 58 78 30 93'], Telephone::decouper('+225 07 58 78 30 93'));
        $this->assertSame(['indicatif' => '33', 'numero' => '6 12 34 56 78'], Telephone::decouper('+33 6 12 34 56 78'));
        // Saisi avant la liste des pays : ivoirien, affiché tel quel.
        $this->assertSame(['indicatif' => '225', 'numero' => '07 58 78 30 93'], Telephone::decouper('07 58 78 30 93'));
        $this->assertSame(['indicatif' => '225', 'numero' => ''], Telephone::decouper(null));
        // Le plus long indicatif connu gagne : +352 (Luxembourg), pas +35…
        $this->assertSame(['indicatif' => '352', 'numero' => '621 123 456'], Telephone::decouper('+352 621 123 456'));
        // Pays hors liste : tout reste dans le champ, « + » compris.
        $this->assertSame(['indicatif' => '225', 'numero' => '+679 123 4567'], Telephone::decouper('+679 123 4567'));
    }

    public function test_composer_puis_decouper_rend_la_saisie(): void
    {
        foreach ([['225', '07 11 11 16 26'], ['33', '6 12 34 56 78'], ['226', '70 12 34 56']] as [$indicatif, $numero]) {
            $this->assertSame(
                ['indicatif' => $indicatif, 'numero' => $numero],
                Telephone::decouper(Telephone::composer($indicatif, $numero))
            );
        }
    }

    public function test_international_donne_le_numero_de_wa_me(): void
    {
        $this->assertSame('2250758783093', Telephone::international('+225 07 58 78 30 93'));
        $this->assertSame('2250758783093', Telephone::international('07 58 78 30 93'));
        $this->assertSame('2250758783093', Telephone::international('225 07 58 78 30 93'));
        $this->assertSame('33612345678', Telephone::international('+33 6 12 34 56 78'));
        $this->assertSame('33612345678', Telephone::international('0033 6 12 34 56 78'));
        $this->assertNull(Telephone::international(''));
    }

    public function test_cle_reunit_les_ecritures_d_un_meme_numero(): void
    {
        $cle = Telephone::cle('07 11 11 16 26');

        $this->assertSame($cle, Telephone::cle('+225 07 11 11 16 26'));
        $this->assertSame($cle, Telephone::cle('0711111626'));
        $this->assertSame($cle, Telephone::cle('00225 07 11 11 16 26'));
        $this->assertNotSame($cle, Telephone::cle('+33 7 11 11 16 26'));
    }

    public function test_est_ivoirien(): void
    {
        $this->assertTrue(Telephone::estIvoirien('+225 07 58 78 30 93'));
        $this->assertTrue(Telephone::estIvoirien('07 58 78 30 93'));
        $this->assertFalse(Telephone::estIvoirien('+33 6 12 34 56 78'));
        $this->assertFalse(Telephone::estIvoirien('0033 6 12 34 56 78'));
        $this->assertFalse(Telephone::estIvoirien(''));
    }
}
