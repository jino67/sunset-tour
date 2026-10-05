@extends('layouts.app')

@section('title', 'Contact | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Contact</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Démarrons la <span class="font-script text-[1.3em] leading-none text-sunset-amber">conversation</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Une question, un événement à privatiser, une envie de croisière : écrivez-nous, un conseiller Sunset Tour revient vers vous rapidement.</p>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 lg:grid-cols-[1.15fr_1fr] lg:gap-10 lg:px-8">

            <div class="elevation-3 relative overflow-hidden rounded-[2rem] bg-white p-8 lg:p-10" data-reveal>
                <div class="dot-grid pointer-events-none absolute -right-4 -top-4 h-28 w-32 text-sunset-coral/25" aria-hidden="true"></div>
                <p class="font-script text-4xl leading-none text-sunset-coral">On vous écoute</p>
                <p class="mt-2 text-sm text-lagoon-800/60">Remplissez le formulaire, un conseiller Sunset Tour revient vers vous rapidement.</p>

                @if (session('contact_success'))
                    <div class="mt-6 flex items-start gap-3 rounded-xl border border-lagoongreen-600/30 bg-lagoongreen-600/10 px-4 py-3 text-sm font-medium text-lagoongreen-700" data-reveal>
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('contact_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        Oups, merci de vérifier les champs ci-dessous.
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5">
                    @csrf

                    {{-- Anti-spam : champ piège invisible (les humains ne le voient jamais, les robots le remplissent) + horodatage chiffré. --}}
                    <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                        <label>Ne remplissez pas ce champ
                            <input type="text" name="site_web" tabindex="-1" autocomplete="off">
                        </label>
                    </div>
                    <input type="hidden" name="hp_temps" value="{{ encrypt(now()->timestamp) }}">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="nom" class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/60">Nom complet</label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Votre nom" class="mt-2 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-4 py-3 text-sm outline-none transition focus:border-sunset-coral focus:bg-white focus:ring-2 focus:ring-sunset-coral/20" required>
                            @error('nom')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/60">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com" class="mt-2 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-4 py-3 text-sm outline-none transition focus:border-sunset-coral focus:bg-white focus:ring-2 focus:ring-sunset-coral/20" required>
                            @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="sujet" class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/60">Sujet</label>
                        <select id="sujet" name="sujet" class="mt-2 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-4 py-3 text-sm outline-none transition focus:border-sunset-coral focus:bg-white focus:ring-2 focus:ring-sunset-coral/20">
                            @foreach (['Réserver une croisière', 'Privatiser un événement', 'Demande de tarifs', 'Autre'] as $opt)
                                <option @selected(old('sujet') === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="message" class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/60">Message</label>
                        <textarea id="message" name="message" rows="4" placeholder="Dites-nous tout…" class="mt-2 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-4 py-3 text-sm outline-none transition focus:border-sunset-coral focus:bg-white focus:ring-2 focus:ring-sunset-coral/20" required>{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button
                        type="submit"
                        class="group/btn gradient-sunset shadow-glow-amber relative isolate flex w-full items-center justify-center gap-2 overflow-hidden rounded-full px-6 py-3.5 text-sm font-semibold text-lagoon-950"
                    >
                        <span class="absolute inset-0 -z-10 -translate-x-full bg-gradient-to-r from-transparent via-white/40 to-transparent transition-transform duration-700 group-hover/btn:translate-x-full"></span>
                        Envoyer le message
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>

            <div class="gradient-lagoon elevation-3 relative isolate overflow-hidden rounded-[2rem] p-8 text-sand-50 lg:p-10" data-reveal>
                <div class="dot-grid pointer-events-none absolute bottom-6 right-6 h-24 w-28 text-sand-50/10" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -left-16 -top-16 h-48 w-48 rounded-full bg-sunset-amber/10 blur-3xl"></div>

                @php $waNumber = config('services.whatsapp.number'); @endphp
                <p class="relative font-serif text-2xl">Nous joindre <span class="font-script text-[1.25em] leading-none text-sunset-amber">directement</span></p>
                <p class="relative mt-2 text-sm text-sand-50/55">Choisissez le canal qui vous convient, on vous répond vite.</p>

                <div class="relative mt-7 divide-y divide-sand-50/10">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Bonjour Sunset Tour !') }}" target="_blank" rel="noopener" class="group -mx-2 flex items-center gap-4 rounded-2xl px-2 py-4 transition-colors hover:bg-sand-50/5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-lagoongreen-600/20 text-lagoongreen-500 transition-transform duration-300 group-hover:scale-110">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 2.1.55 4.06 1.6 5.83L2 22l4.4-1.15a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.8 14.13c-.24.68-1.42 1.3-1.95 1.35-.5.05-1.13.07-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.8-4.17-4.94-4.36-.15-.19-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.46.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.83 2.04.9 2.19.07.15.12.32.02.51-.42.83-.87 1-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.07 1.31 2.36 1.46.29.15.46.13.63-.08.17-.2.72-.84.91-1.13.19-.29.39-.24.65-.15.26.1 1.66.78 1.95.93.29.15.48.22.55.34.07.12.07.71-.17 1.39Z"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-sand-50">WhatsApp</span>
                            <span class="block text-xs text-sand-50/50">La réponse la plus rapide</span>
                        </span>
                        <span class="shrink-0 text-sand-50/30 transition-all duration-300 group-hover:translate-x-1 group-hover:text-sunset-amber" aria-hidden="true">→</span>
                    </a>
                    <a href="mailto:info@sunset-tour.com" class="group -mx-2 flex items-center gap-4 rounded-2xl px-2 py-4 transition-colors hover:bg-sand-50/5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-sunset-amber/15 text-sunset-amber transition-transform duration-300 group-hover:scale-110"><x-nav-icon name="mail" class="h-5 w-5" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-sand-50">Par email</span>
                            <span class="block truncate text-xs text-sand-50/50">info@sunset-tour.com</span>
                        </span>
                        <span class="shrink-0 text-sand-50/30 transition-all duration-300 group-hover:translate-x-1 group-hover:text-sunset-amber" aria-hidden="true">→</span>
                    </a>
                    <a href="tel:+2250758783093" class="group -mx-2 flex items-center gap-4 rounded-2xl px-2 py-4 transition-colors hover:bg-sand-50/5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-sunset-amber/15 text-sunset-amber transition-transform duration-300 group-hover:scale-110">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 5.5c0 8.3 6.7 15 15 15 .78 0 1.4-.63 1.4-1.4v-2.6c0-.62-.42-1.15-1.02-1.3l-2.9-.72c-.5-.12-1.02.05-1.35.45l-.98 1.2a11.3 11.3 0 0 1-5.3-5.3l1.2-.98c.4-.33.57-.85.45-1.35l-.72-2.9C8.05 4.42 7.52 4 6.9 4H4.3c-.77 0-1.4.62-1.4 1.4Z"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-sand-50">Par téléphone</span>
                            <span class="block text-xs text-sand-50/50">+225 07 58 78 30 93 · Lun–Ven 08h–17h30</span>
                        </span>
                        <span class="shrink-0 text-sand-50/30 transition-all duration-300 group-hover:translate-x-1 group-hover:text-sunset-amber" aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="relative mt-6 flex items-start gap-3 border-t border-sand-50/10 pt-6 text-sm text-sand-50/70">
                    <x-nav-icon name="compass" class="mt-0.5 h-4 w-4 shrink-0 text-sunset-amber/70" />
                    <p>Riviera Triangle, Cocody · Abidjan, Côte d'Ivoire<br><span class="text-xs text-sand-50/40">Autres lignes : +225 27 35 95 75 72 · +225 07 89 12 77 02</span></p>
                </div>

                <div class="relative mt-6 border-t border-sand-50/10 pt-6">
                    <p class="text-xs uppercase tracking-wide text-sand-50/40">Réseaux</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="https://www.facebook.com/sunsettourci" target="_blank" rel="noopener" class="rounded-full border border-sand-50/15 bg-sand-50/5 px-3.5 py-1.5 text-xs font-medium text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">Facebook</a>
                        <a href="https://www.instagram.com/sunnsettour_officiel/" target="_blank" rel="noopener" class="rounded-full border border-sand-50/15 bg-sand-50/5 px-3.5 py-1.5 text-xs font-medium text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">Instagram</a>
                        <a href="https://www.tiktok.com/@sunsettour.ci" target="_blank" rel="noopener" class="rounded-full border border-sand-50/15 bg-sand-50/5 px-3.5 py-1.5 text-xs font-medium text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">TikTok</a>
                        <a href="https://www.linkedin.com/in/tour-sunset-croisi%C3%A8rebateau/" target="_blank" rel="noopener" class="rounded-full border border-sand-50/15 bg-sand-50/5 px-3.5 py-1.5 text-xs font-medium text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">LinkedIn</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
