@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Messages de contact')

@section('content')

    <p class="text-sm text-lagoon-800/60">Les messages envoyés depuis le formulaire de la page <span class="font-medium text-lagoon-900">Contact</span>.</p>

    <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Expéditeur</th>
                    <th class="px-6 py-4">Sujet</th>
                    <th class="px-6 py-4">Reçu le</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($messages as $message)
                    <tr class="{{ $message->lu ? '' : 'bg-sunset-amber/[0.04]' }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @unless ($message->lu)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-sunset-coral" title="Non lu"></span>
                                @endunless
                                <div>
                                    <p class="font-medium text-lagoon-900">{{ $message->nom }}</p>
                                    <p class="text-lagoon-800/50">{{ $message->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $message->sujet ?: '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/60">{{ $message->created_at->translatedFormat('d M Y · H\hi') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-sunset-coral hover:underline">Ouvrir</a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline"
                                onsubmit="return confirm('Supprimer ce message ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-lagoon-800/50">Aucun message pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
    </div>

@endsection
