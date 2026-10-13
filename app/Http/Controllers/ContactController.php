<?php

namespace App\Http\Controllers;

use App\Models\MessageContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Accuse de reception commun aux formulaires du site. Annoncer un delai
     * vaut mieux qu'un remerciement vague : le visiteur sait a partir de quand
     * s'inquieter, et l'equipe sait a quoi elle s'engage.
     */
    private const MESSAGE_SUCCES = "Nous vous remercions pour votre demande. Nous l'avons bien reçue, et notre équipe la traite dans un délai de 3 heures.";

    public function store(Request $request): RedirectResponse
    {
        // Anti-spam : si ça ressemble à un robot, on renvoie le même message de
        // succès (le bot ne se doute de rien) mais on n'enregistre RIEN.
        if ($this->ressembleAuSpam($request)) {
            return back()->with('contact_success', self::MESSAGE_SUCCES);
        }

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'sujet' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        MessageContact::create($data);

        return back()->with('contact_success', self::MESSAGE_SUCCES);
    }

    /**
     * Détection de bot sans clé ni service externe :
     *  1. honeypot : un champ invisible ("site_web") que seuls les robots remplissent ;
     *  2. temps de remplissage : un formulaire soumis en moins de 3 s est un robot.
     */
    private function ressembleAuSpam(Request $request): bool
    {
        if (filled($request->input('site_web'))) {
            return true;
        }

        try {
            $renduLe = (int) decrypt($request->input('hp_temps'));
        } catch (\Throwable $e) {
            // Horodatage absent ou trafiqué → soumission non légitime.
            return true;
        }

        return (now()->timestamp - $renduLe) < 3;
    }
}
