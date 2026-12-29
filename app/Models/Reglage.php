<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Reglage extends Model
{
    protected $table = 'reglages';

    protected $fillable = ['cle', 'valeur'];

    public const CLE_CACHE = 'reglages-site';

    /**
     * Pages de contenu que l'admin peut retirer du site public. Clé = nom de route,
     * valeur = libellé affiché en back-office. Les pages structurelles (accueil,
     * contact, réservation, mentions légales) n'y figurent pas : les masquer
     * casserait la navigation ou les obligations légales.
     */
    public const PAGES_MASQUABLES = [
        'vie-a-bord' => 'Vie à bord',
        'flotte' => 'Flotte',
        'privatisation' => 'Privatisation',
        'souvenirs' => 'Galerie',
        'blog' => 'Blog',
    ];

    /** Clés des réglages d'envoi des récapitulatifs de réservation. */
    public const CLE_EMAIL_PRINCIPAL = 'emails.principal';

    public const CLE_EMAIL_COPIES = 'emails.copies';

    /** Boîte réellement relevée chez LWS, et expéditeur des emails du site. */
    public const EMAIL_PRINCIPAL_DEFAUT = 'contact@sunset-tour.com';

    public static function emailPrincipal(): ?string
    {
        $valeur = trim((string) (self::tout()[self::CLE_EMAIL_PRINCIPAL] ?? self::EMAIL_PRINCIPAL_DEFAUT));

        return filter_var($valeur, FILTER_VALIDATE_EMAIL) ? $valeur : null;
    }

    /**
     * Destinataires internes d'un récapitulatif de réservation : l'adresse
     * principale, puis les copies saisies en back-office.
     *
     * Les séparateurs acceptés sont la virgule, le point-virgule, l'espace et le
     * retour à la ligne : personne ne doit avoir à deviner lequel utiliser. Les
     * adresses invalides sont écartées silencieusement plutôt que de faire
     * échouer tout l'envoi, et les doublons sont retirés sans tenir compte de la
     * casse.
     */
    public static function emailsNotification(): array
    {
        $brut = (string) (self::tout()[self::CLE_EMAIL_COPIES] ?? '');
        $morceaux = preg_split('/[\s,;]+/', $brut, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $adresses = array_merge(
            array_filter([self::emailPrincipal()]),
            array_filter($morceaux, fn (string $a) => (bool) filter_var($a, FILTER_VALIDATE_EMAIL)),
        );

        $uniques = [];
        foreach ($adresses as $adresse) {
            $uniques[mb_strtolower($adresse)] = $adresse;
        }

        return array_values($uniques);
    }

    /** Clé du thème visuel du site. */
    /*
     * Acompte : le client peut ne regler qu'une partie en ligne et solder le
     * jour du depart. Le minimum est un pourcentage du total, reglable ici :
     * un acompte de 500 F sur une reservation a 115 000 bloquerait une place
     * pour rien.
     */
    public const CLE_ACOMPTE_ACTIF = 'acompte.actif';

    public const CLE_ACOMPTE_POURCENTAGE = 'acompte.pourcentage';

    public const ACOMPTE_POURCENTAGE_DEFAUT = 30;

    /*
     * Mode de calcul du minimum : un pourcentage du total, ou un montant fixe
     * par personne (un groupe de dix ne doit pas bloquer dix places avec
     * l'acompte d'une seule).
     */
    public const CLE_ACOMPTE_MODE = 'acompte.mode';

    public const CLE_ACOMPTE_FIXE = 'acompte.fixe';

    public const ACOMPTE_MODES = [
        'pourcentage' => 'Un pourcentage du total',
        'fixe' => 'Un montant fixe par personne',
    ];

    public static function acompteMode(): string
    {
        $mode = (string) (self::tout()[self::CLE_ACOMPTE_MODE] ?? 'pourcentage');

        return array_key_exists($mode, self::ACOMPTE_MODES) ? $mode : 'pourcentage';
    }

    /** Montant fixe par personne, en FCFA, au moins 500. */
    public static function acompteFixeParPersonne(): int
    {
        return max(500, (int) (self::tout()[self::CLE_ACOMPTE_FIXE] ?? 10000));
    }

    public static function acompteActif(): bool
    {
        return (string) (self::tout()[self::CLE_ACOMPTE_ACTIF] ?? '0') === '1';
    }

    /** Pourcentage minimum, borne entre 5 et 100. */
    public static function acomptePourcentage(): int
    {
        $valeur = (int) (self::tout()[self::CLE_ACOMPTE_POURCENTAGE] ?? self::ACOMPTE_POURCENTAGE_DEFAUT);

        return max(5, min(100, $valeur ?: self::ACOMPTE_POURCENTAGE_DEFAUT));
    }

    /**
     * Acompte minimum pour un montant donne, arrondi aux 500 F superieurs.
     *
     * Les tarifs sont en milliers de francs : un minimum a 34 500 se lit mieux
     * que 34 497, et aucun operateur ne manipule des francs a l'unite.
     */
    public static function acompteMinimum(int $total, int $personnes = 1): int
    {
        if ($total <= 0) {
            return 0;
        }

        $brut = self::acompteMode() === 'fixe'
            ? self::acompteFixeParPersonne() * max(1, $personnes)
            : (int) ceil($total * self::acomptePourcentage() / 100);

        return min($total, (int) (ceil($brut / 500) * 500));
    }

    /** Description du minimum, pour le back-office et la page de réservation. */
    public static function acompteDescription(): string
    {
        return self::acompteMode() === 'fixe'
            ? number_format(self::acompteFixeParPersonne(), 0, ',', ' ').' FCFA par personne'
            : self::acomptePourcentage().' % du total';
    }

    /** Types de bénéficiaire des codes promo, un par ligne (l'admin en ajoute). */
    public const CLE_PROMO_TYPES = 'promo.types';

    /** @return list<string> */
    public static function typesBeneficiaire(): array
    {
        $brut = self::tout()[self::CLE_PROMO_TYPES] ?? null;

        if ($brut === null || trim((string) $brut) === '') {
            return CodePromo::TYPES_DEFAUT;
        }

        $types = array_map(fn ($t) => mb_substr(trim($t), 0, 60), preg_split('/\R/u', (string) $brut) ?: []);

        return array_values(array_unique(array_filter($types, fn ($t) => $t !== ''))) ?: CodePromo::TYPES_DEFAUT;
    }

    public const CLE_WEBCHAT_ETIQUETTE = 'webchat.etiquette';

    public const WEBCHAT_ETIQUETTES = [
        'courte' => 'Échangez avec nous 👋',
        'question' => 'Une question ? Échangez avec nous',
        'aucune' => null,
    ];

    /** Texte de l'étiquette, ou null si l'administrateur l'a retirée. */
    public static function etiquetteWebchat(): ?string
    {
        $choix = (string) (self::tout()[self::CLE_WEBCHAT_ETIQUETTE] ?? 'courte');

        return array_key_exists($choix, self::WEBCHAT_ETIQUETTES)
            ? self::WEBCHAT_ETIQUETTES[$choix]
            : self::WEBCHAT_ETIQUETTES['courte'];
    }

    public static function choixEtiquetteWebchat(): string
    {
        $choix = (string) (self::tout()[self::CLE_WEBCHAT_ETIQUETTE] ?? 'courte');

        return array_key_exists($choix, self::WEBCHAT_ETIQUETTES) ? $choix : 'courte';
    }

    /**
     * En-tête de la section « Trois raisons » de l'accueil (les cartes, elles,
     * sont des blocs de contenu). Un champ laissé vide reprend le texte
     * d'origine : la section n'est jamais sans titre.
     */
    public const RAISONS_ENTETE = [
        'accueil.raisons.surtitre' => "Le récit d'une traversée",
        'accueil.raisons.titre' => 'Trois raisons de faire une balade avec',
        'accueil.raisons.accent' => 'Sunset Tour',
    ];

    /** @return array{surtitre: string, titre: string, accent: string} */
    public static function enteteRaisons(): array
    {
        $reglages = self::tout();
        $entete = [];

        foreach (self::RAISONS_ENTETE as $cle => $defaut) {
            $valeur = trim((string) ($reglages[$cle] ?? ''));
            $entete[substr($cle, strlen('accueil.raisons.'))] = $valeur !== '' ? $valeur : $defaut;
        }

        return $entete;
    }

    public const CLE_THEME = 'theme.site';

    /**
     * Habillages disponibles. La clé est la valeur posée sur `data-theme` dans
     * <html> ; les variables de couleur correspondantes vivent dans `app.css`.
     * `or-blanc` n'a pas de bloc CSS : c'est le thème par défaut, celui que
     * `@theme` définit déjà sur `:root`.
     */
    public const THEMES = [
        'or-blanc' => [
            'nom' => 'Or & blanc',
            'detail' => 'La charte du client : ses deux jaunes, du blanc, du noir pour le texte.',
            'apercu' => ['#ffffff', '#ffc300', '#ffd60a', '#121212'],
        ],
        'or-nuit' => [
            'nom' => 'Or & nuit',
            'detail' => 'Les mêmes jaunes sur des noirs chauds. Plus feutré, plus nocturne.',
            'apercu' => ['#faf7f0', '#ffc300', '#ffd60a', '#0a0802'],
        ],
        'lagune' => [
            'nom' => 'Lagune',
            'detail' => 'Le bleu nuit des débuts, avec les mêmes accents dorés.',
            'apercu' => ['#fdfbf7', '#ffc300', '#ffd60a', '#000814'],
        ],
    ];

    public static function theme(): string
    {
        $choisi = (string) (self::tout()[self::CLE_THEME] ?? '');

        return array_key_exists($choisi, self::THEMES) ? $choisi : array_key_first(self::THEMES);
    }

    protected static function booted(): void
    {
        // Un réglage est lu à chaque rendu de page : il est mis en cache, et toute
        // écriture le vide pour que le changement soit visible immédiatement.
        static::saved(fn () => Cache::forget(self::CLE_CACHE));
        static::deleted(fn () => Cache::forget(self::CLE_CACHE));
    }

    /**
     * @return array<string, string|null>
     *
     * Un réglage absent ne doit jamais faire tomber le site : si la table n'existe
     * pas encore (fichiers déployés avant la migration), on se rabat sur un jeu vide,
     * donc sur les valeurs par défaut. Le site se comporte comme avant la fonction.
     */
    public static function tout(): array
    {
        try {
            return Cache::rememberForever(
                self::CLE_CACHE,
                fn () => static::query()->pluck('valeur', 'cle')->all(),
            );
        } catch (\Throwable) {
            return [];
        }
    }

    public static function definir(string $cle, ?string $valeur): void
    {
        static::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
    }

    /**
     * Une page est visible par défaut : tant que l'admin n'a rien décidé, le site
     * se comporte comme avant l'arrivée de ce réglage.
     */
    public static function pageVisible(string $route): bool
    {
        if (! array_key_exists($route, self::PAGES_MASQUABLES)) {
            return true;
        }

        return (self::tout()['page.'.$route] ?? '1') === '1';
    }

    /** Noms de route des pages masquables actuellement retirées du site. */
    public static function pagesMasquees(): array
    {
        return array_values(array_filter(
            array_keys(self::PAGES_MASQUABLES),
            fn (string $route) => ! self::pageVisible($route),
        ));
    }
}
