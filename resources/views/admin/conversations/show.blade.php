@extends('layouts.admin')

@section('title', 'Conversation '.$conversation->titre())
@section('heading', $conversation->titre())

@section('content')

    <a href="{{ route('admin.conversations.index') }}" class="text-sm text-lagoon-800/60 hover:underline">← Tous les échanges</a>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <span class="rounded-lg px-3 py-1 text-xs font-semibold {{ $conversation->canalBadge() }}">{{ $conversation->canalLibelle() }}</span>
        <span class="text-xs text-lagoon-800/50">
            {{ $conversation->nombre_messages }} messages ·
            dernier le {{ $conversation->dernier_message_le?->translatedFormat('d F Y à H\hi') }}
        </span>

        @if ($conversation->canal === 'whatsapp')
            <a href="tel:{{ $conversation->telephoneLisible() }}" class="ml-auto rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-xs font-medium text-lagoon-900 transition hover:border-lagoon-900/40">Appeler {{ $conversation->telephoneLisible() }}</a>
        @endif
    </div>

    {{--
        Relais humain : qui a la main sur ce fil, sur WhatsApp comme sur le
        webchat. L'assistant se tait tant que la pause court ; elle dure
        24 heures et repart à chaque réponse d'un conseiller (voir RelaisHumain).
    --}}
    @php $enPause = $conversation->botEnPause(); @endphp
        <div class="mt-6 flex flex-wrap items-center gap-4 rounded-xl border px-5 py-4 {{ $conversation->attendUnConseiller() ? 'border-sunset-coral/50 bg-sunset-amber/15' : 'border-sand-100 bg-white' }}">
            <div class="min-w-0 flex-1 text-sm">
                @if ($conversation->attendUnConseiller())
                    <p class="font-semibold text-lagoon-950">Ce client attend un conseiller depuis le {{ $conversation->relais_demande_le->translatedFormat('d F à H\hi') }}.</p>
                    <p class="mt-1 text-lagoon-800/70">L'assistant ne lui répond plus. Répondez-lui ci-dessous, ou rendez la main à l'assistant.</p>
                @elseif ($enPause)
                    <p class="font-semibold text-lagoon-950">Un conseiller a la main{{ $conversation->relais_par ? ' ('.$conversation->relais_par.')' : '' }}.</p>
                    <p class="mt-1 text-lagoon-800/70">L'assistant reste silencieux jusqu'au {{ $conversation->bot_en_pause_jusqu_au->translatedFormat('d F à H\hi') }}, puis reprend de lui-même.</p>
                @else
                    <p class="font-semibold text-lagoon-950">L'assistant répond à ce client.</p>
                    <p class="mt-1 text-lagoon-800/70">Prenez la main pour qu'il se taise pendant que vous lui écrivez.</p>
                @endif
            </div>

            @if ($enPause)
                <form method="POST" action="{{ route('admin.conversations.rendre', $conversation) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-lagoon-900/20 bg-white px-4 py-2 text-sm font-medium text-lagoon-900 transition hover:border-lagoon-900/50">Rendre la main à l'assistant</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.conversations.prendre', $conversation) }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Prendre la main</button>
                </form>
            @endif
        </div>

    {{--
        Le fil se lit comme une messagerie : le visiteur à gauche, l'assistant
        à droite. C'est la disposition que tout le monde connaît, donc celle qui
        demande le moins d'effort pour relire un échange.
    --}}
    <div class="mt-6 space-y-4 rounded-xl border border-sand-100 bg-sand-50 p-5">
        @foreach ($conversation->messages as $message)
            @php
                // Visiteur à gauche ; à droite l'assistant (sombre) ou un conseiller (doré).
                [$bulle, $etiquette, $discret] = match (true) {
                    $message->estVisiteur() => ['bg-white text-lagoon-900 ring-1 ring-lagoon-900/5', 'text-lagoon-800/40', 'text-lagoon-800/35'],
                    $message->estConseiller() => ['bg-sunset-amber text-lagoon-950', 'text-lagoon-950/60', 'text-lagoon-950/45'],
                    default => ['bg-lagoon-950 text-sand-50', 'text-sunset-amber/70', 'text-sand-50/40'],
                };
            @endphp
            <div class="flex {{ $message->estVisiteur() ? 'justify-start' : 'justify-end' }}">
                <div class="max-w-[80%] rounded-xl px-4 py-3 shadow-sm {{ $bulle }}">
                    <p class="text-[10px] font-semibold uppercase tracking-wider {{ $etiquette }}">
                        {{ $message->estVisiteur() ? 'Visiteur' : ($message->estConseiller() ? 'Conseiller'.($message->auteur ? ' · '.$message->auteur : '') : 'Assistant') }}
                    </p>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed">{{ $message->contenu }}</p>
                    <p class="mt-2 text-[10px] {{ $discret }}">
                        {{ $message->created_at->translatedFormat('d/m/Y H\hi') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    {{--
        Réponse d'un conseiller : sur WhatsApp avec le numéro officiel, sur le
        webchat dans la fenêtre de discussion du visiteur.
    --}}
    <div id="repondre" class="mt-6 rounded-xl border border-sand-100 bg-white p-5 shadow-card">
            @if ($conversation->peutRecevoirUneReponse())
                <form method="POST" action="{{ route('admin.conversations.repondre', $conversation) }}">
                    @csrf
                    <label for="message" class="text-sm font-medium text-lagoon-900">Répondre au client</label>
                    <textarea id="message" name="message" rows="4" maxlength="1600" required
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">{{ old('message') }}</textarea>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        @if ($conversation->canal === 'webchat')
                            <button type="submit" class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-semibold text-lagoon-950">Envoyer dans le webchat</button>
                            <p class="text-xs text-lagoon-800/55">
                                S'affiche dans la fenêtre du visiteur s'il est sur le site, sinon à son prochain passage avec le même navigateur. L'assistant se tait ensuite pendant 24 heures.
                            </p>
                        @else
                            <button type="submit" class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-semibold text-lagoon-950">Envoyer sur WhatsApp</button>
                            <p class="text-xs text-lagoon-800/55">
                                Part du numéro officiel Sunset Tour. L'assistant se tait ensuite pendant 24 heures.
                            </p>
                        @endif
                    </div>
                </form>
            @else
                <p class="text-sm font-medium text-lagoon-900">Réponse écrite impossible</p>
                <p class="mt-1.5 max-w-2xl text-sm text-lagoon-800/65">
                    Le dernier message du client date de plus de 24 heures : WhatsApp n'autorise plus de réponse libre
                    tant qu'il n'a pas réécrit. Appelez-le au {{ $conversation->telephoneLisible() }}.
                </p>
            @endif
    </div>

    <div class="mt-8 rounded-xl border border-red-200 bg-white p-5">
        <p class="text-sm font-medium text-lagoon-900">Supprimer cette conversation</p>
        <p class="mt-1.5 max-w-xl text-xs text-lagoon-800/55">
            Définitif. À faire si un visiteur demande l'effacement de ses messages, ou pour
            nettoyer un échange sans intérêt.
        </p>
        <form method="POST" action="{{ route('admin.conversations.destroy', $conversation) }}" class="mt-4"
            onsubmit="return confirm('Supprimer définitivement cette conversation ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Supprimer</button>
        </form>
    </div>

@endsection
