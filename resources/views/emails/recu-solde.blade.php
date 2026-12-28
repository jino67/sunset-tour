@php
    $f = fn (int $m) => number_format($m, 0, ',', ' ').' FCFA';
    $versements = $reservation->paiements()->reussis()->get();
@endphp

<x-mail-shell
    :titre="'Reçu de paiement '.$reservation->reference"
    surtitre="Paiement soldé"
>

    <p style="margin:0 0 16px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#1c1c1c;">
        Bonjour {{ trim($reservation->prenom.' '.$reservation->nom) }},
    </p>

    <p style="margin:0 0 24px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#4d4d4d;">
        <strong style="color:#121212;">Félicitations ! Votre paiement est soldé.</strong>
        Merci d'avoir choisi Sunset Tour. Bonne balade en bateau !
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        @foreach (array_filter([
            'Réservation' => $reservation->reference,
            'Sortie' => $reservation->croisiere_libelle,
            'Pass' => $reservation->pass_libelle,
            'Participants' => $reservation->compositionLibelle(),
        ]) as $etiquette => $valeur)
            <tr>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a; width:42%;">{{ $etiquette }}</td>
                <td style="padding:9px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">{{ $valeur }}</td>
            </tr>
        @endforeach
    </table>

    <p style="margin:24px 0 8px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Versements</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        @foreach ($versements as $v)
            <tr>
                <td style="padding:8px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#4d4d4d;">
                    {{ $v->typeLibelle() }} · {{ ($v->encaisse_le ?? $v->created_at)?->translatedFormat('d/m/Y') }} · {{ $v->moyenLibelle() }}
                </td>
                <td align="right" style="padding:8px 0; border-bottom:1px solid #f0f0f0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">{{ $f((int) $v->montant) }}</td>
            </tr>
        @endforeach
        <tr>
            <td style="padding:12px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; color:#1c1c1c; font-weight:bold;">Total réglé</td>
            <td align="right" style="padding:12px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:16px; color:#1c1c1c; font-weight:bold;">{{ $f($reservation->montantPaye()) }}</td>
        </tr>
        <tr>
            <td style="padding:4px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a;">Reste à payer</td>
            <td align="right" style="padding:4px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:13px; color:#8a8a8a;">0 FCFA</td>
        </tr>
    </table>

    <p style="margin:24px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
        Votre billet reste consultable ici :
        <a href="{{ $reservation->urlBillet() }}" style="color:#2b2b2b;">{{ $reservation->urlBillet() }}</a>
    </p>

    <p style="margin:18px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#1c1c1c;">
        À bientôt sur la lagune,<br>
        <strong>L'équipe Sunset Tour</strong>
    </p>

</x-mail-shell>
