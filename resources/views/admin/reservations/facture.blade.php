<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $reservation->estPayee() ? 'Facture' : 'Proforma' }} {{ $reservation->reference }} · Sunset Tour</title>
        <meta name="robots" content="noindex, nofollow">
        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:600,700|instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css'])
        <style>
            @media print {
                .no-print { display: none !important; }
                body { background: #fff !important; }
                .facture-card { box-shadow: none !important; border: none !important; }
            }
        </style>
    </head>
    <body class="bg-sand-100 font-sans text-lagoon-900 antialiased">
        <div class="mx-auto max-w-2xl px-6 py-10">
            <div class="no-print mb-6 flex items-center justify-between">
                <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-sm text-lagoon-800/60 transition hover:text-lagoon-900">← Retour au dossier</a>
                <button onclick="window.print()" class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-semibold text-lagoon-950">Imprimer / PDF</button>
            </div>

            <div class="facture-card rounded-xl bg-white p-10 shadow-card ring-1 ring-lagoon-900/5">
                <div class="flex items-start justify-between gap-6">
                    <div>
                        <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-14 w-auto">
                        <p class="mt-3 text-xs leading-relaxed text-lagoon-800/60">
                            GOOD FOR YOU SARL<br>
                            Cocody, Abidjan, Côte d'Ivoire<br>
                            +225 27 35 95 75 72
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-serif text-2xl text-lagoon-950">{{ $reservation->estPayee() ? 'Facture' : 'Proforma' }}</p>
                        <p class="mt-1 font-mono text-sm font-semibold text-lagoon-800">{{ $reservation->reference }}</p>
                        <p class="mt-1 text-xs text-lagoon-800/50">{{ $reservation->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                </div>

                <div class="my-8 h-px bg-lagoon-900/10"></div>

                <div class="grid grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-lagoon-800/40">Facturé à</p>
                        <p class="mt-1 font-medium text-lagoon-950">{{ $reservation->nom }}</p>
                        <p class="text-lagoon-800/60">{{ $reservation->telephone }}</p>
                        @if ($reservation->email)<p class="text-lagoon-800/60">{{ $reservation->email }}</p>@endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs uppercase tracking-wide text-lagoon-800/40">Statut</p>
                        <p class="mt-1 font-medium text-lagoon-950">{{ $reservation->statutLibelle() }}</p>
                        <p class="text-lagoon-800/60">Paiement : {{ $reservation->paiementStatutLibelle() }}</p>
                        @if ($reservation->moyen_paiement)<p class="text-lagoon-800/60">{{ $reservation->moyen_paiement }}</p>@endif
                    </div>
                </div>

                <table class="mt-8 w-full text-sm">
                    <thead>
                        <tr class="border-b border-lagoon-900/10 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="py-2 font-medium">Prestation</th>
                            <th class="py-2 text-center font-medium">Pers.</th>
                            <th class="py-2 text-right font-medium">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-lagoon-900/5">
                            <td class="py-4">
                                <p class="font-medium text-lagoon-950">Croisière lagunaire Sunset Tour</p>
                                <p class="text-xs text-lagoon-800/50">{{ $reservation->croisiere_libelle ?? 'Croisière à préciser' }}</p>
                            </td>
                            <td class="py-4 text-center text-lagoon-800/70">{{ $reservation->nombre_personnes }}</td>
                            <td class="py-4 text-right font-medium text-lagoon-950">
                                @php $brut = $reservation->code_promo && $reservation->montant_initial ? $reservation->montant_initial : $reservation->montant; @endphp
                                {{ $brut ? number_format($brut, 0, ',', ' ').' FCFA' : '·' }}
                            </td>
                        </tr>
                        @if ($reservation->code_promo && $reservation->reduction_promo > 0)
                            <tr class="border-b border-lagoon-900/5">
                                <td class="py-3 text-lagoon-800/70">Réduction, code promo {{ $reservation->code_promo }}</td>
                                <td></td>
                                <td class="py-3 text-right text-lagoon-800/70">-{{ number_format($reservation->reduction_promo, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <div class="mt-6 flex justify-end">
                    <div class="w-56 text-sm">
                        <div class="flex justify-between border-t border-lagoon-900/10 pt-3 text-base font-semibold text-lagoon-950">
                            <span>Total</span>
                            <span>{{ $reservation->montant ? number_format($reservation->montant, 0, ',', ' ').' FCFA' : '·' }}</span>
                        </div>
                    </div>
                </div>

                <p class="mt-10 text-center text-xs text-lagoon-800/40">Merci de votre confiance · Sunset Tour · GOOD FOR YOU SARL</p>
            </div>
        </div>
    </body>
</html>
