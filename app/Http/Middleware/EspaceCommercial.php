<?php

namespace App\Http\Middleware;

use App\Models\Commercial;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Garde de l'espace commercial : un commercial connecté, actif, dont le code
 * d'accès n'a pas changé depuis la connexion, et qui n'est pas resté inactif
 * plus de 30 minutes (cahier des charges, parties 6.1 et 7.2).
 */
class EspaceCommercial
{
    public const SESSION = 'espace_commercial';

    public const INACTIVITE_SECONDES = 1800;

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session()->get(self::SESSION);
        $commercial = isset($session['id']) ? Commercial::find($session['id']) : null;

        $motif = match (true) {
            ! $commercial => 'Connectez-vous pour accéder à votre espace.',
            ! $commercial->actif => 'Ce compte est désactivé. Contactez l\'administrateur.',
            ($session['empreinte'] ?? null) !== $commercial->empreinte() => 'Votre code d\'accès a changé : connectez-vous avec le nouveau.',
            now()->timestamp - (int) ($session['activite'] ?? 0) > self::INACTIVITE_SECONDES => 'Vous avez été déconnecté après 30 minutes sans activité.',
            default => null,
        };

        if ($motif) {
            $request->session()->forget(self::SESSION);

            return redirect()->route('espace.connexion')->with('espace_message', $motif);
        }

        $request->session()->put(self::SESSION.'.activite', now()->timestamp);
        $request->attributes->set('commercial', $commercial);
        view()->share('commercial', $commercial);

        $response = $next($request);

        // Rien de cet espace ne reste en cache : après déconnexion, le bouton
        // Précédent ne doit pas réafficher les saisies.
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
