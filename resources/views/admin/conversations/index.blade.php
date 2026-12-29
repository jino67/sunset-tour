@extends('layouts.admin')

@section('title', 'Conversations')
@section('heading', "Échanges de l'assistant")

@section('content')

    <p class="max-w-2xl text-sm text-lagoon-800/60">
        Tout ce que l'assistant a répondu aux visiteurs, sur le webchat du site comme sur WhatsApp.
        Sur WhatsApp, quand un client demande un conseiller, l'équipe est prévenue par e-mail,
        l'assistant se tait, et vous répondez depuis le fil avec le numéro officiel.
    </p>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.conversations.index', ['filtre' => 'a-traiter']) }}"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ $aTraiter ? 'border-transparent bg-sunset-coral text-lagoon-950' : ($enAttente > 0 ? 'border-sunset-coral/60 bg-sunset-amber/15 text-lagoon-950' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30') }}">
            Conseiller demandé <span class="ml-1 text-xs font-bold">{{ $enAttente }}</span>
        </a>
        <a href="{{ route('admin.conversations.index') }}"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ ! $canal && ! $aTraiter ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}">
            Tous <span class="ml-1 text-xs {{ ! $canal && ! $aTraiter ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $total }}</span>
        </a>
        @foreach (\App\Models\Conversation::CANAUX as $cle => $libelle)
            <a href="{{ route('admin.conversations.index', ['canal' => $cle]) }}"
                class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ $canal === $cle ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}">
                {{ $libelle }}
                <span class="ml-1 text-xs {{ $canal === $cle ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $compteurs[$cle] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    @if ($conversations->isEmpty())
        <div class="mt-6 rounded-xl border border-sand-100 bg-white py-16 text-center">
            <p class="text-sm text-lagoon-800/55">{{ $aTraiter ? 'Aucun client n\'attend de conseiller.' : 'Aucun échange '.($canal ? 'sur ce canal' : 'pour le moment').'.' }}</p>
        </div>
    @else
        <ul class="mt-6 divide-y divide-sand-100 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
            @foreach ($conversations as $conversation)
                <li>
                    <a href="{{ route('admin.conversations.show', $conversation) }}" class="flex items-start gap-4 px-5 py-4 transition hover:bg-sand-50">
                        <span class="mt-0.5 shrink-0 rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $conversation->canalBadge() }}">
                            {{ $conversation->canalLibelle() }}
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="flex items-center gap-2">
                                <span class="truncate font-medium text-lagoon-900">{{ $conversation->titre() }}</span>
                                @unless ($conversation->lu)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-sunset-coral" title="Non lue"></span>
                                @endunless
                                @if ($conversation->attendUnConseiller())
                                    <span class="shrink-0 rounded-lg bg-sunset-coral px-2 py-0.5 text-[11px] font-semibold text-lagoon-950">Conseiller demandé</span>
                                @elseif ($conversation->botEnPause())
                                    <span class="shrink-0 rounded-lg bg-lagoon-900/10 px-2 py-0.5 text-[11px] font-medium text-lagoon-800/70">Conseiller en ligne</span>
                                @endif
                            </span>
                            <span class="mt-0.5 block truncate text-sm text-lagoon-800/55">{{ $conversation->apercu() }}</span>
                        </span>

                        <span class="shrink-0 text-right">
                            <span class="block text-xs text-lagoon-800/45">
                                {{ $conversation->dernier_message_le?->translatedFormat('d/m/Y H\hi') }}
                            </span>
                            <span class="mt-0.5 block text-[11px] text-lagoon-800/35">{{ $conversation->nombre_messages }} messages</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">{{ $conversations->links() }}</div>
    @endif

@endsection
