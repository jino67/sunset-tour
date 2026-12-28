<ul class="mt-4 divide-y divide-sand-100 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
    @foreach ($saisies as $s)
        <li>
            <a href="{{ route('espace.modifier', $s) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 text-sm transition hover:bg-sand-50">
                <span class="min-w-0">
                    <span class="font-medium text-lagoon-900">{{ $s->formulaire->titre }}</span>
                    <span class="block truncate text-xs text-lagoon-800/60">{{ $s->apercu($s->formulaire->champs) ?: 'Saisie vide' }}</span>
                </span>
                <span class="flex items-center gap-3 text-xs">
                    <span class="text-lagoon-800/50">{{ $s->updated_at->format('d/m/Y H:i') }}</span>
                    <span class="rounded-lg px-2.5 py-1 font-medium {{ $s->estBrouillon() ? 'bg-sunset-amber/25 text-lagoon-950' : 'bg-lagoongreen-600/10 text-lagoongreen-700' }}">{{ \App\Models\Saisie::STATUTS[$s->statut] }}</span>
                </span>
            </a>
        </li>
    @endforeach
</ul>
