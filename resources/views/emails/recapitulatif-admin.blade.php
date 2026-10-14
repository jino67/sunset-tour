@php
    $lignes = array_filter([
        'Référence' => $reservation->reference,
        'Croisière' => $reservation->croisiere_libelle,
        'Participants' => $reservation->nombre_personnes.' personne'.($reservation->nombre_personnes > 1 ? 's' : ''),
        'Composition' => $reservation->compositionLibelle(),
        'Pass' => $reservation->pass_libelle,
        'Montant' => $reservation->montant ? number_format($reservation->montant, 0, ',', ' ').' FCFA' : null,
        'Deja regle' => $reservation->montantPaye() > 0 ? number_format($reservation->montantPaye(), 0, ',', ' ').' FCFA' : null,
        'Reste a regler le jour du depart' => ($reservation->montantPaye() > 0 && $reservation->resteAPayer() > 0)
            ? number_format($reservation->resteAPayer(), 0, ',', ' ').' FCFA'
            : null,
        'Moyen de paiement' => $reservation->moyen_paiement,
        'Statut' => $reservation->statutLibelle(),
        'Origine' => $reservation->source,
        'Reçue le' => $reservation->created_at?->translatedFormat('d/m/Y à H\hi'),
    ]);
@endphp

<x-mail-shell
    :titre="'Réservation '.$reservation->reference"
    surtitre="Copie interne"
>

    <p style="margin:0 0 22px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#1c1c1c;">
        Nouvelle réservation reçue sur le site.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border:1px solid #f0f0f0; border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <p style="margin:0 0 4px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Client</p>
                <p style="margin:0 0 10px; font-family:Helvetica,Arial,sans-serif; font-size:17px; font-weight:bold; color:#121212;">{{ $reservation->nomComplet() }}</p>

                <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $reservation->telephone) }}" style="color:#2b2b2b; text-decoration:none;">{{ $reservation->telephone }}</a>
                    @if ($reservation->email)
                        <br><a href="mailto:{{ $reservation->email }}" style="color:#2b2b2b; text-decoration:none;">{{ $reservation->email }}</a>
                    @else
                        <br><span style="color:#8a8a8a;">Aucune adresse email fournie</span>
                    @endif
                </p>
            </td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
        @foreach ($lignes as $etiquette => $valeur)
            <tr>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a; width:42%;">{{ $etiquette }}</td>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">{{ $valeur }}</td>
            </tr>
        @endforeach
    </table>

    @if ($reservation->commentaire)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
            <tr>
                <td style="background-color:#fafafa; border-left:3px solid #ffc300; border-radius:8px; padding:14px 16px;">
                    <p style="margin:0 0 6px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Commentaire du client</p>
                    <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#2b2b2b;">{{ $reservation->commentaire }}</p>
                </td>
            </tr>
        </table>
    @endif

    @if ($qrPng)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
            <tr>
                <td align="center" style="padding:6px 0;">
                    <img
                        src="{{ $message->embedData($qrPng, 'billet-'.$reservation->reference.'.png', 'image/png') }}"
                        alt="QR code de la réservation {{ $reservation->reference }}"
                        width="130"
                        height="130"
                        style="display:block; width:130px; height:130px; border:1px solid #f0f0f0; border-radius:8px;"
                    >
                    <p style="margin:8px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:12px; color:#8a8a8a;">Billet du client</p>
                </td>
            </tr>
        </table>
    @endif

    @php $lienWhatsApp = $reservation->lienWhatsApp(); @endphp

    @if ($lienWhatsApp)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px;">
            <tr>
                <td align="center" style="background-color:#2f6f62; border-radius:8px;">
                    <a
                        href="{{ $lienWhatsApp }}"
                        style="display:inline-block; padding:13px 28px; font-family:Helvetica,Arial,sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;"
                    >Contacter le client sur WhatsApp</a>
                </td>
            </tr>
        </table>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px;">
        <tr>
            <td align="center" style="background-color:#121212; border-radius:8px;">
                <a
                    href="{{ route('admin.reservations.show', $reservation) }}"
                    style="display:inline-block; padding:13px 28px; font-family:Helvetica,Arial,sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;"
                >Ouvrir la fiche en back-office</a>
            </td>
        </tr>
    </table>

</x-mail-shell>
