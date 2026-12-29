<?php

namespace App\Support;

/**
 * Numéros de téléphone : indicatif pays + numéro.
 *
 * Les formulaires proposent l'indicatif dans une liste (+225 par défaut) à
 * côté du champ du numéro ; le middleware FusionnerIndicatifs recompose les
 * deux en une seule valeur, « +225 07 58 78 30 93 », avant toute validation.
 * Les numéros enregistrés avant l'arrivée de la liste n'ont pas d'indicatif
 * (« 07 58 78 30 93 ») : tout ce qui relit un numéro les traite comme
 * ivoiriens, comme avant.
 */
final class Telephone
{
    public const INDICATIF_DEFAUT = '225';

    /**
     * Pays proposés, par groupe. Un pays absent reste possible : le visiteur
     * tape son numéro complet en commençant par « + ».
     *
     * @var array<string, array<string, string>> groupe => [nom => indicatif]
     */
    public const PAYS = [
        'Afrique' => [
            'Afrique du Sud' => '27',
            'Algérie' => '213',
            'Bénin' => '229',
            'Burkina Faso' => '226',
            'Cameroun' => '237',
            'Cap-Vert' => '238',
            'Centrafrique' => '236',
            'Congo' => '242',
            'Congo (RDC)' => '243',
            'Égypte' => '20',
            'Éthiopie' => '251',
            'Gabon' => '241',
            'Gambie' => '220',
            'Ghana' => '233',
            'Guinée' => '224',
            'Guinée-Bissau' => '245',
            'Guinée équatoriale' => '240',
            'Kenya' => '254',
            'Liberia' => '231',
            'Madagascar' => '261',
            'Mali' => '223',
            'Maroc' => '212',
            'Maurice' => '230',
            'Mauritanie' => '222',
            'Niger' => '227',
            'Nigeria' => '234',
            'Rwanda' => '250',
            'Sénégal' => '221',
            'Sierra Leone' => '232',
            'Tchad' => '235',
            'Togo' => '228',
            'Tunisie' => '216',
        ],
        'Europe' => [
            'Allemagne' => '49',
            'Belgique' => '32',
            'Espagne' => '34',
            'France' => '33',
            'Italie' => '39',
            'Luxembourg' => '352',
            'Monaco' => '377',
            'Pays-Bas' => '31',
            'Portugal' => '351',
            'Royaume-Uni' => '44',
            'Suisse' => '41',
        ],
        'Amériques' => [
            'Brésil' => '55',
            'États-Unis / Canada' => '1',
            'Haïti' => '509',
        ],
        'Moyen-Orient et Asie' => [
            'Arabie saoudite' => '966',
            'Chine' => '86',
            'Émirats arabes unis' => '971',
            'Inde' => '91',
            'Japon' => '81',
            'Liban' => '961',
            'Qatar' => '974',
            'Turquie' => '90',
        ],
    ];

    /**
     * Pays où le 0 initial fait partie du numéro et se garde après
     * l'indicatif : en Côte d'Ivoire depuis 2021 (07 58 78 30 93 donne
     * +225 07 58 78 30 93), en Italie pour les fixes. Ailleurs, le 0 est un
     * préfixe national qu'on retire (06 12 34 56 78 en France donne
     * +33 6 12 34 56 78).
     */
    private const ZERO_CONSERVE = ['225', '39'];

    /** @return list<string> Tous les indicatifs de la liste, sans doublon. */
    public static function indicatifs(): array
    {
        $tous = [self::INDICATIF_DEFAUT];
        foreach (self::PAYS as $pays) {
            $tous = array_merge($tous, array_values($pays));
        }

        return array_values(array_unique($tous));
    }

    /**
     * Assemble l'indicatif choisi et le numéro saisi.
     *
     * Un numéro tapé avec son propre indicatif (« +33… » ou « 0033… »)
     * l'emporte sur la liste : c'est aussi la voie pour un pays qui n'y figure
     * pas. Les espaces du visiteur sont gardés, pour un affichage lisible.
     */
    public static function composer(?string $indicatif, ?string $numero): ?string
    {
        $numero = trim(preg_replace('/\s+/u', ' ', (string) $numero) ?? '');
        if ($numero === '') {
            return null;
        }

        if (str_starts_with($numero, '+')) {
            return '+'.ltrim(substr($numero, 1));
        }
        if (str_starts_with($numero, '00')) {
            return '+'.ltrim(substr($numero, 2));
        }

        $indicatif = preg_replace('/\D/', '', (string) $indicatif) ?? '';
        if ($indicatif === '' || strlen($indicatif) > 4) {
            $indicatif = self::INDICATIF_DEFAUT;
        }

        // Indicatif retapé sans « + » (« 225 07 58… » avec +225 choisi).
        $chiffres = preg_replace('/\D/', '', $numero) ?? '';
        if ($indicatif === self::INDICATIF_DEFAUT && strlen($chiffres) === 13 && str_starts_with($chiffres, '225')) {
            $numero = ltrim(preg_replace('/^\s*2\s*2\s*5/', '', $numero) ?? $numero);
        }

        if (! in_array($indicatif, self::ZERO_CONSERVE, true)) {
            $numero = ltrim(preg_replace('/^0/', '', $numero) ?? $numero);
        }

        return '+'.$indicatif.' '.$numero;
    }

    /**
     * L'inverse, pour réafficher une valeur dans le formulaire : l'indicatif
     * pour la liste, le reste pour le champ. Un numéro sans indicatif (saisi
     * avant la liste) revient avec +225.
     *
     * @return array{indicatif: string, numero: string}
     */
    public static function decouper(?string $valeur): array
    {
        $valeur = trim((string) $valeur);

        $international = null;
        if (str_starts_with($valeur, '+')) {
            $international = ltrim(substr($valeur, 1));
        } elseif (str_starts_with($valeur, '00')) {
            $international = ltrim(substr($valeur, 2));
        }

        if ($international === null) {
            return ['indicatif' => self::INDICATIF_DEFAUT, 'numero' => $valeur];
        }

        $chiffres = preg_replace('/\D/', '', $international) ?? '';
        $trouve = null;
        foreach (self::indicatifs() as $indicatif) {
            if (str_starts_with($chiffres, $indicatif) && ($trouve === null || strlen($indicatif) > strlen($trouve))) {
                $trouve = $indicatif;
            }
        }

        if ($trouve === null) {
            // Pays hors liste : on garde tout dans le champ, « + » compris.
            return ['indicatif' => self::INDICATIF_DEFAUT, 'numero' => '+'.$international];
        }

        // Retire les chiffres de l'indicatif, quels que soient les espaces.
        $reste = $international;
        for ($i = 0, $n = strlen($trouve); $i < $n; $i++) {
            $reste = ltrim(substr(ltrim($reste), 1));
        }

        return ['indicatif' => $trouve, 'numero' => $reste];
    }

    /**
     * Numéro au format international sans « + », celui de wa.me et de
     * WhatsApp : 2250758783093. Un numéro sans indicatif est ivoirien.
     */
    public static function international(?string $valeur): ?string
    {
        $brut = trim((string) $valeur);
        $chiffres = preg_replace('/\D/', '', $brut) ?? '';

        if ($chiffres === '') {
            return null;
        }
        if (str_starts_with($brut, '+')) {
            return $chiffres;
        }
        if (str_starts_with($chiffres, '00')) {
            return substr($chiffres, 2);
        }
        // « 225 07 58… » tapé sans « + » : déjà préfixé. Un numéro national
        // ivoirien a 10 chiffres, il ne peut pas être pris pour celui-là.
        if (strlen($chiffres) > 10 && str_starts_with($chiffres, self::INDICATIF_DEFAUT)) {
            return $chiffres;
        }

        return self::INDICATIF_DEFAUT.$chiffres;
    }

    /**
     * Clé de comparaison : deux écritures du même numéro donnent la même clé,
     * avec ou sans +225, avec ou sans espaces. Sert à regrouper un client.
     */
    public static function cle(?string $valeur): string
    {
        $chiffres = preg_replace('/\D/', '', (string) $valeur) ?? '';

        if (str_starts_with($chiffres, '00')) {
            $chiffres = substr($chiffres, 2);
        }
        if (strlen($chiffres) === 13 && str_starts_with($chiffres, self::INDICATIF_DEFAUT)) {
            $chiffres = substr($chiffres, 3);
        }

        return $chiffres;
    }

    /**
     * Le numéro peut-il payer en Mobile Money ivoirien ? Oui s'il porte
     * +225, ou s'il n'a pas d'indicatif (ancienne saisie, numéro local).
     */
    public static function estIvoirien(?string $valeur): bool
    {
        $brut = trim((string) $valeur);
        if ($brut === '') {
            return false;
        }

        if (str_starts_with($brut, '+') || str_starts_with($brut, '00')) {
            return str_starts_with(self::international($brut) ?? '', self::INDICATIF_DEFAUT);
        }

        return true;
    }
}
