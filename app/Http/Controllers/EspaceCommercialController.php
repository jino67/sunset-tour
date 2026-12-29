<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EspaceCommercial;
use App\Models\Commercial;
use App\Models\Formulaire;
use App\Models\Saisie;
use App\Services\StatistiquesPromo;
use App\Support\ReponsesFormulaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Espace commercial (cahier des charges, module 4) : connexion par
 * identifiant et code d'accès, saisie des documents de suivi, brouillons,
 * consultation et modification de ses propres saisies, résultats de son code
 * promo.
 *
 * Un commercial n'atteint jamais la saisie d'un autre : toutes les requêtes
 * partent de SES saisies, et une saisie d'autrui répond 404.
 */
class EspaceCommercialController extends Controller
{
    private const ESSAIS = 5;

    private const BLOCAGE_SECONDES = 900;

    // ─── Connexion ───────────────────────────────────────────────────────────

    public function connexion(Request $request): View|RedirectResponse
    {
        if ($request->session()->has(EspaceCommercial::SESSION.'.id')) {
            return redirect()->route('espace.accueil');
        }

        return view('espace.connexion');
    }

    public function seConnecter(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'identifiant' => ['required', 'string', 'max:60'],
            'code' => ['required', 'string', 'max:60'],
        ], [
            'identifiant.required' => 'Saisissez votre identifiant.',
            'code.required' => "Saisissez votre code d'accès.",
        ]);

        $identifiant = Commercial::normaliserIdentifiant($donnees['identifiant']);
        // Deux compteurs : par compte visé, et par adresse, pour qu'on ne puisse
        // ni s'acharner sur un compte, ni passer d'un compte à l'autre.
        $cles = ['espace:'.$identifiant.'|'.$request->ip(), 'espace-ip:'.$request->ip()];

        foreach ($cles as $i => $cle) {
            if (RateLimiter::tooManyAttempts($cle, $i === 0 ? self::ESSAIS : self::ESSAIS * 3)) {
                $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);

                return back()->withInput($request->only('identifiant'))->withErrors([
                    'code' => "Trop d'essais. Pour votre sécurité, réessayez dans {$minutes} minute".($minutes > 1 ? 's' : '').'.',
                ]);
            }
        }

        $commercial = Commercial::where('identifiant', $identifiant)->first();

        if (! $commercial || ! $commercial->verifierCode($donnees['code'])) {
            foreach ($cles as $cle) {
                RateLimiter::hit($cle, self::BLOCAGE_SECONDES);
            }

            return back()->withInput($request->only('identifiant'))->withErrors([
                'code' => "Identifiant ou code d'accès incorrect.",
            ]);
        }

        if (! $commercial->actif) {
            return back()->withInput($request->only('identifiant'))->withErrors([
                'code' => "Ce compte est désactivé. Contactez l'administrateur.",
            ]);
        }

        RateLimiter::clear($cles[0]);
        $request->session()->regenerate();
        $request->session()->put(EspaceCommercial::SESSION, [
            'id' => $commercial->id,
            'empreinte' => $commercial->empreinte(),
            'activite' => now()->timestamp,
        ]);
        $commercial->forceFill(['derniere_connexion_le' => now()])->save();

        return redirect()->route('espace.accueil');
    }

    public function deconnexion(Request $request): RedirectResponse
    {
        $request->session()->forget(EspaceCommercial::SESSION);
        $request->session()->regenerateToken();

        return redirect()->route('espace.connexion')->with('espace_message', 'Vous êtes déconnecté.');
    }

    // ─── Espace ──────────────────────────────────────────────────────────────

    public function accueil(Request $request): View
    {
        $commercial = $this->commercial($request);

        $formulaires = Formulaire::actifs()
            ->withCount([
                'saisies as envoyees' => fn ($q) => $q->where('commercial_id', $commercial->id)->where('statut', 'envoyee'),
                'saisies as brouillons' => fn ($q) => $q->where('commercial_id', $commercial->id)->where('statut', 'brouillon'),
            ])
            ->get();

        return view('espace.accueil', [
            'formulaires' => $formulaires,
            'dernieres' => $commercial->saisies()->with('formulaire.champs')->latest('updated_at')->limit(6)->get(),
            'relances' => $this->relances($commercial),
            'promo' => $this->resultatsPromo($commercial),
        ]);
    }

    public function creer(Request $request, Formulaire $formulaire): View
    {
        abort_unless($formulaire->actif, 404);

        // « Noter l'échange » depuis une relance : le client est déjà rempli.
        $prefill = array_filter([
            'telephone_du_client' => is_string($request->query('telephone')) ? mb_substr($request->query('telephone'), 0, 40) : null,
            'nom_du_client' => is_string($request->query('nom')) ? mb_substr($request->query('nom'), 0, 150) : null,
            'action_realisee' => $request->filled('telephone') ? 'Relance' : null,
        ]);

        return view('espace.saisie', [
            'formulaire' => $formulaire,
            'champs' => $formulaire->champsActifs()->get(),
            'saisie' => null,
            'prefill' => $prefill,
        ]);
    }

    public function enregistrer(Request $request, Formulaire $formulaire): RedirectResponse
    {
        abort_unless($formulaire->actif, 404);
        $envoi = $request->input('action') === 'envoyer';

        $saisie = $this->commercial($request)->saisies()->create([
            'formulaire_id' => $formulaire->id,
            'statut' => $envoi ? 'envoyee' : 'brouillon',
            'valeurs' => ReponsesFormulaire::lire($request, $formulaire, $envoi),
            'envoyee_le' => $envoi ? now() : null,
        ]);

        return $this->apresEnregistrement($saisie, $envoi);
    }

    public function saisies(Request $request): View
    {
        $commercial = $this->commercial($request);
        $formulaire = $request->filled('formulaire') ? Formulaire::where('cle', $request->query('formulaire'))->first() : null;
        $statut = array_key_exists((string) $request->query('statut'), Saisie::STATUTS) ? $request->query('statut') : null;

        return view('espace.saisies', [
            'saisies' => $commercial->saisies()
                ->with('formulaire.champs')
                ->when($formulaire, fn ($q) => $q->where('formulaire_id', $formulaire->id))
                ->when($statut, fn ($q) => $q->where('statut', $statut))
                ->latest('updated_at')
                ->paginate(20)
                ->withQueryString(),
            'formulaires' => Formulaire::actifs()->get(),
            'formulaireChoisi' => $formulaire,
            'statut' => $statut,
        ]);
    }

    public function modifier(Request $request, Saisie $saisie): View
    {
        $this->verifierProprietaire($request, $saisie);

        return view('espace.saisie', [
            'formulaire' => $saisie->formulaire,
            'champs' => $saisie->formulaire->champsActifs()->get(),
            'saisie' => $saisie,
            'prefill' => [],
        ]);
    }

    public function mettreAJour(Request $request, Saisie $saisie): RedirectResponse
    {
        $this->verifierProprietaire($request, $saisie);
        // Une saisie envoyée le reste : on la corrige, on ne la repasse pas en brouillon.
        $envoi = $request->input('action') === 'envoyer' || ! $saisie->estBrouillon();

        $saisie->update([
            'valeurs' => ReponsesFormulaire::lire($request, $saisie->formulaire, $envoi, $saisie->valeurs ?? []),
            'statut' => $envoi ? 'envoyee' : 'brouillon',
            'envoyee_le' => $saisie->envoyee_le ?? ($envoi ? now() : null),
        ]);

        return $this->apresEnregistrement($saisie, $envoi);
    }

    // ─── Privé ───────────────────────────────────────────────────────────────

    private function commercial(Request $request): Commercial
    {
        return $request->attributes->get('commercial');
    }

    private function verifierProprietaire(Request $request, Saisie $saisie): void
    {
        abort_unless($saisie->commercial_id === $this->commercial($request)->id, 404);
    }

    private function apresEnregistrement(Saisie $saisie, bool $envoi): RedirectResponse
    {
        return redirect()->route('espace.saisies', ['formulaire' => $saisie->formulaire->cle])
            ->with('espace_succes', $envoi ? 'Saisie enregistrée.' : 'Brouillon enregistré : vous pourrez le compléter plus tard.');
    }

    /**
     * Relances à faire, tirées du suivi commercial comme l'onglet RELANCES du
     * classeur d'origine : pour chaque client (son téléphone), le dernier
     * échange envoyé, s'il n'est ni abandonné ni confirmé.
     */
    private function relances(Commercial $commercial): array
    {
        $formulaire = Formulaire::where('cle', 'suivi-commercial')->first();
        if (! $formulaire) {
            return [];
        }

        $aujourdhui = now()->startOfDay();
        $parClient = [];

        $commercial->saisies()->where('formulaire_id', $formulaire->id)->where('statut', 'envoyee')
            ->orderBy('id')->get()
            ->each(function (Saisie $s) use (&$parClient) {
                // Même client avec ou sans +225 : une seule relance.
                $tel = \App\Support\Telephone::cle($s->valeur('telephone_du_client'));
                if ($tel === '') {
                    return;
                }
                $date = (string) $s->valeur('date_de_lechange');
                if (! isset($parClient[$tel]) || $date >= (string) $parClient[$tel]->valeur('date_de_lechange')) {
                    $parClient[$tel] = $s;
                }
            });

        $relances = [];
        foreach ($parClient as $s) {
            $quand = $s->valeur('prochaine_relance');
            if (! $quand || in_array($s->valeur('statut_apres_lechange'), ['Abandonné', 'Réservation confirmée'], true)) {
                continue;
            }
            $date = rescue(fn () => \Carbon\Carbon::parse($quand)->startOfDay(), null, false);
            if (! $date || $date->gt($aujourdhui->copy()->addDays(7))) {
                continue;
            }
            $relances[] = [
                'saisie' => $s,
                'date' => $date,
                'etat' => $date->lt($aujourdhui) ? 'En retard' : ($date->eq($aujourdhui) ? "Aujourd'hui" : 'À venir'),
            ];
        }

        usort($relances, fn ($a, $b) => $a['date'] <=> $b['date']);

        return $relances;
    }

    /** Résultats du code promo du commercial, en lecture seule. */
    private function resultatsPromo(Commercial $commercial): ?array
    {
        $code = $commercial->codePromo;
        if (! $code) {
            return null;
        }

        $reservations = $code->reservations()->with('offre')->where('statut', 'confirmee')->get();
        $places = [];
        foreach ($reservations as $r) {
            foreach (StatistiquesPromo::placesParFormule($r) as $formule => $n) {
                $places[$formule] = ($places[$formule] ?? 0) + $n;
            }
        }

        return [
            'code' => $code,
            'reservations' => $reservations->count(),
            'places' => $places,
            'places_total' => array_sum($places),
            'derniere' => $reservations->max('created_at'),
        ];
    }
}
