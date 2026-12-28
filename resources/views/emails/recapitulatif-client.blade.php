@php
    $confirmee = $reservation->statut === 'confirmee';
    $lignes = array_filter([
        'Croisière' => $reservation->croisiere_libelle,
        'Départ' => $reservation->croisiere?->lieu_depart,
        'Participants' => $reservation->nombre_personnes.' personne'.($reservation->nombre_personnes > 1 ? 's' : ''),
        // Code promo : le prix initial et la réduction restent lisibles (cahier
        // des charges des codes promo, partie 4.2).
        'Prix initial' => $reservation->code_promo && $reservation->montant_initial
            ? number_format($reservation->montant_initial, 0, ',', ' ').' FCFA'
            : null,
        'Code promo' => $reservation->code_promo
            ? $reservation->code_promo.($reservation->reduction_promo > 0 ? ' : -'.number_format($reservation->reduction_promo, 0, ',', ' ').' FCFA' : '')
            : null,
        ($reservation->code_promo ? 'Total à payer' : 'Montant') => $reservation->montant ? number_format($reservation->montant, 0, ',', ' ').' FCFA' : null,
        'Deja regle' => $reservation->montantPaye() > 0 ? number_format($reservation->montantPaye(), 0, ',', ' ').' FCFA' : null,
        'Reste a regler le jour du depart' => ($reservation->montantPaye() > 0 && $reservation->resteAPayer() > 0)
            ? number_format($reservation->resteAPayer(), 0, ',', ' ').' FCFA'
            : null,
        'Moyen de paiement' => $reservation->moyen_paiement,
        // Le code de paiement permet de solder en ligne, même à bord.
        'Code pour solder en ligne' => ($reservation->code_paiement && $reservation->resteAPayer() > 0)
            ? $reservation->code_paiement.' (sur '.preg_replace('#^https?://#', '', route('solder')).')'
            : null,
    ]);
@endphp

<x-mail-shell
    :titre="'Réservation '.$reservation->reference"
    surtitre="Récapitulatif de réservation"
>

    <p style="margin:0 0 16px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#1c1c1c;">
        Bonjour {{ $reservation->nom }},
    </p>

    <p style="margin:0 0 24px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#4d4d4d;">
        @if ($confirmation)
            Votre réservation est confirmée. Voici votre billet d'embarquement, à présenter le jour de la croisière.
        @else
            Nous avons bien reçu votre demande de réservation. Voici votre récapitulatif et votre billet d'embarquement.
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border:1px solid #f0f0f0; border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <p style="margin:0 0 4px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Référence</p>
                <p style="margin:0; font-family:'Courier New',Courier,monospace; font-size:24px; font-weight:bold; letter-spacing:2px; color:#121212;">{{ $reservation->reference }}</p>
            </td>
        </tr>
    </table>

    @if (count($lignes) > 0)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
            @foreach ($lignes as $etiquette => $valeur)
                <tr>
                    <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a; width:42%;">{{ $etiquette }}</td>
                    <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">{{ $valeur }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    @if ($qrPng)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px;">
            <tr>
                <td align="center" style="background-color:#121212; border-radius:12px; padding:26px 20px;">
                    <p style="margin:0 0 16px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#ffd60a;">Billet d'embarquement</p>

                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="background-color:#ffffff; border-radius:10px; padding:10px;">
                                <img
                                    src="{{ $message->embedData($qrPng, 'billet-'.$reservation->reference.'.png', 'image/png') }}"
                                    alt="QR code de la réservation {{ $reservation->reference }}"
                                    width="200"
                                    height="200"
                                    style="display:block; width:200px; height:200px; border:0;"
                                >
                            </td>
                        </tr>
                    </table>

                    <p style="margin:16px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:rgba(253,251,247,0.72);">
                        Présentez ce code à l'embarquement.<br>
                        Il est valable une seule fois.
                    </p>
                </td>
            </tr>
        </table>

        <p style="margin:14px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:13px; line-height:21px; color:#8a8a8a; text-align:center;">
            Les images ne s'affichent pas ?
            <a href="{{ $reservation->urlBillet() }}" style="color:#2b2b2b;">Ouvrir le billet en ligne</a>
        </p>
    @else
        <p style="margin:24px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
            Votre billet est consultable ici :
            <a href="{{ $reservation->urlBillet() }}" style="color:#2b2b2b;">{{ $reservation->urlBillet() }}</a>
        </p>
    @endif

    @unless ($confirmee)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px;">
            <tr>
                <td style="background-color:#fdf4e7; border-left:3px solid #ffc300; border-radius:6px; padding:14px 16px;">
                    <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:13px; line-height:21px; color:#2b2b2b;">
                        Votre réservation est en attente de confirmation. Notre équipe vous recontacte pour finaliser le paiement et valider votre place.
                    </p>
                </td>
            </tr>
        </table>
    @endunless

    <p style="margin:26px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
        Une question ? Répondez à cet email ou appelez le +225 27 35 95 75 72.
    </p>

    <p style="margin:18px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#1c1c1c;">
        À bientôt sur la lagune,<br>
        <strong>L'équipe Sunset Tour</strong>
    </p>

</x-mail-shell>
