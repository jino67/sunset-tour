@extends('layouts.admin')

@section('title', 'Conversations')
@section('heading', "Échanges de l'assistant")

@section('content')

    <p class="max-w-2xl text-sm text-lagoon-800/60">
        Tout ce que l'assistant a répondu aux visiteurs, sur le webchat du site comme sur WhatsApp.
        Ouvrez un fil pour le relire, et reprenez la main par WhatsApp quand une demande mérite
        un humain.
    </p>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.conversations.index') }}"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ ! $canal ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}">
            Tous <span class="ml-1 text-xs {{ ! $canal ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $total }}</span>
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
            <p class="text-sm text-lagoon-800/55">Aucun échange {{ $canal ? 'sur ce canal' : 'pour le moment' }}.</p>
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
