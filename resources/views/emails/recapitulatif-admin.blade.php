@php
    $lignes = array_filter([
        'Référence' => $reservation->reference,
        'Croisière' => $reservation->croisiere_libelle,
        'Participants' => $reservation->nombre_personnes.' personne'.($reservation->nombre_personnes > 1 ? 's' : ''),
        'Montant' => $reservation->montant ? number_format($reservation->montant, 0, ',', ' ').' FCFA' : null,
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

    <p style="margin:0 0 22px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#0f2231;">
        Nouvelle réservation reçue sur le site.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fdfbf7; border:1px solid #efe2cc; border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <p style="margin:0 0 4px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a9aa5;">Client</p>
                <p style="margin:0 0 10px; font-family:Helvetica,Arial,sans-serif; font-size:17px; font-weight:bold; color:#081620;">{{ $reservation->nom }}</p>

                <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#44606f;">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $reservation->telephone) }}" style="color:#c2410c; text-decoration:none;">{{ $reservation->telephone }}</a>
                    @if ($reservation->email)
                        <br><a href="mailto:{{ $reservation->email }}" style="color:#c2410c; text-decoration:none;">{{ $reservation->email }}</a>
                    @else
                        <br><span style="color:#8a9aa5;">Aucune adresse email fournie</span>
                    @endif
                </p>
            </td>
        </tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
        @foreach ($lignes as $etiquette => $valeur)
            <tr>
                <td style="padding:9px 0; border-bottom:1px solid #f1e8d8; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a9aa5; width:42%;">{{ $etiquette }}</td>
                <td style="padding:9px 0; border-bottom:1px solid #f1e8d8; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#0f2231; font-weight:bold;">{{ $valeur }}</td>
            </tr>
        @endforeach
    </table>

    @if ($qrPng)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
            <tr>
                <td align="center" style="padding:6px 0;">
                    <img
                        src="{{ $message->embedData($qrPng, 'billet-'.$reservation->reference.'.png', 'image/png') }}"
                        alt="QR code de la réservation {{ $reservation->reference }}"
                        width="130"
                        height="130"
                        style="display:block; width:130px; height:130px; border:1px solid #efe2cc; border-radius:8px;"
                    >
                    <p style="margin:8px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:12px; color:#8a9aa5;">Billet du client</p>
                </td>
            </tr>
        </table>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px;">
        <tr>
            <td align="center" style="background-color:#081620; border-radius:999px;">
                <a
                    href="{{ route('admin.reservations.show', $reservation) }}"
                    style="display:inline-block; padding:13px 28px; font-family:Helvetica,Arial,sans-serif; font-size:14px; font-weight:bold; color:#fdfbf7; text-decoration:none;"
                >Ouvrir la fiche en back-office</a>
            </td>
        </tr>
    </table>

</x-mail-shell>
