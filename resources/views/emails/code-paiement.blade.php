@php
    $f = fn (int $m) => number_format($m, 0, ',', ' ').' FCFA';
    $lienSolde = route('solder', ['code' => $reservation->code_paiement]);
@endphp

<x-mail-shell
    :titre="'Code de paiement '.$reservation->code_paiement"
    surtitre="Acompte reçu"
>

    <p style="margin:0 0 16px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#1c1c1c;">
        Bonjour {{ trim($reservation->prenom.' '.$reservation->nom) }},
    </p>

    <p style="margin:0 0 24px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#4d4d4d;">
        Votre acompte est bien reçu. Votre code de paiement est <strong style="color:#121212;">{{ $reservation->code_paiement }}</strong>.
        Gardez-le : il vous permettra de solder votre paiement en ligne, même à bord.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#121212; border-radius:12px;">
        <tr>
            <td align="center" style="padding:24px 20px;">
                <p style="margin:0 0 8px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#ffd60a;">Votre code de paiement</p>
                <p style="margin:0; font-family:'Courier New',Courier,monospace; font-size:32px; font-weight:bold; letter-spacing:4px; color:#ffffff;">{{ $reservation->code_paiement }}</p>
            </td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
        @foreach (array_filter([
            'Sortie' => $reservation->croisiere_libelle,
            'Montant total' => $reservation->montant ? $f((int) $reservation->montant) : null,
            'Acompte réglé' => $f($reservation->montantPaye()),
            'Reste à payer' => $f($reservation->resteAPayer()),
        ]) as $etiquette => $valeur)
            <tr>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a; width:42%;">{{ $etiquette }}</td>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">{{ $valeur }}</td>
            </tr>
        @endforeach
    </table>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:28px auto 0;">
        <tr>
            <td style="background-color:#ffc300; border-radius:8px;">
                <a href="{{ $lienSolde }}" style="display:inline-block; padding:13px 26px; font-family:Helvetica,Arial,sans-serif; font-size:15px; font-weight:bold; color:#121212; text-decoration:none;">Solder mon paiement</a>
            </td>
        </tr>
    </table>

    <p style="margin:14px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:13px; line-height:21px; color:#8a8a8a; text-align:center;">
        Ou rendez-vous sur {{ preg_replace('#^https?://#', '', route('solder')) }} et saisissez votre code.
    </p>

    <p style="margin:26px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
        Une question ? Répondez à cet email ou appelez le +225 27 35 95 75 72.
    </p>

    <p style="margin:18px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#1c1c1c;">
        À bientôt sur la lagune,<br>
        <strong>L'équipe Sunset Tour</strong>
    </p>

</x-mail-shell>
