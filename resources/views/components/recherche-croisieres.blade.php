@props(['zones' => [], 'themes' => [], 'selected' => [], 'floating' => false])

<form
    method="GET"
    action="{{ route('nos-croisieres') }}"
    class="{{ $floating ? 'relative z-20 -mb-14 px-4 sm:-mb-16' : '' }} mx-auto w-full max-w-4xl"
>
    <div class="elevation-4 grid gap-4 rounded-[1.75rem] bg-sand-50/92 p-5 ring-1 ring-lagoon-900/5 backdrop-blur-xl backdrop-saturate-150 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-stretch sm:gap-0 sm:rounded-full sm:p-2 sm:pl-6">
        <label class="group flex flex-col justify-center sm:px-4">
            <span class="text-[10px] font-medium uppercase tracking-[0.15em] text-lagoon-800/40">Zone de départ</span>
            <span class="relative mt-1">
                <select name="zone" class="w-full appearance-none border-0 bg-transparent p-0 pr-5 text-sm font-medium text-lagoon-900 focus:outline-none focus:ring-0">
                    <option value="">Toutes les zones</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone }}" @selected(($selected['zone'] ?? '') === $zone)>{{ $zone }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-0 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-lagoon-800/40" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
            </span>
        </label>

        <label class="group flex flex-col justify-center border-t border-lagoon-900/10 pt-3 sm:border-l sm:border-t-0 sm:px-4 sm:pt-0">
            <span class="text-[10px] font-medium uppercase tracking-[0.15em] text-lagoon-800/40">Thème</span>
            <span class="relative mt-1">
                <select name="theme" class="w-full appearance-none border-0 bg-transparent p-0 pr-5 text-sm font-medium text-lagoon-900 focus:outline-none focus:ring-0">
                    <option value="">Tous les thèmes</option>
                    @foreach ($themes as $theme)
                        <option value="{{ $theme }}" @selected(($selected['theme'] ?? '') === $theme)>{{ $theme }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-0 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-lagoon-800/40" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
            </span>
        </label>

        <label class="flex flex-col justify-center border-t border-lagoon-900/10 pt-3 sm:border-l sm:border-t-0 sm:px-4 sm:pt-0">
            <span class="text-[10px] font-medium uppercase tracking-[0.15em] text-lagoon-800/40">Date</span>
            <input
                type="date" name="date" value="{{ $selected['date'] ?? '' }}"
                class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-medium text-lagoon-900 focus:outline-none focus:ring-0"
            >
        </label>

        <button type="submit" class="gradient-sunset mt-1 flex items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-medium text-lagoon-950 sm:mt-0">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="9" r="6" /><path d="M17 17l-3.5-3.5" stroke-linecap="round" /></svg>
            Rechercher
        </button>
    </div>
</form>
