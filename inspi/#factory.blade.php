@extends('layouts.dashboard-layout')

@section('content')
<div class="p-8 md:p-12">
    <header class="mb-12">
        <h2 class="text-4xl font-black uppercase tracking-tighter italic">
            Digital <span style="color: var(--theme-primary)">Factory</span>
        </h2>
        <div class="flex items-center space-x-4 mt-2">
            <span class="h-[1px] w-12" style="background: var(--theme-primary)"></span>
            <p class="text-[10px] font-black uppercase tracking-[0.4em] opacity-40">Studio de création IA & Solutions SaaS</p>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="p-8 rounded-[40px] border relative overflow-hidden group" style="border-color: var(--theme-border); background: rgba(255,255,255,0.01)">
                <div class="relative z-10">
                    <span class="text-[9px] font-black uppercase text-[var(--theme-primary)] tracking-widest">Service Premium</span>
                    <h3 class="text-2xl font-black uppercase mt-2 mb-4">Chatbot IA Personnalisé</h3>
                    <p class="text-[11px] opacity-60 leading-relaxed uppercase tracking-widest max-w-md">Nous développons votre propre intelligence artificielle entraînée sur vos documents et données d'entreprise.</p>
                    <div class="mt-8 flex space-x-4">
                        <button class="px-6 py-3 bg-[var(--theme-primary)] rounded-xl text-[10px] font-black uppercase tracking-widest">Commander</button>
                        <button class="px-6 py-3 bg-white/5 border border-white/10 rounded-xl text-[10px] font-black uppercase tracking-widest">Voir Démo</button>
                    </div>
                </div>
                <i class="fa-solid fa-brain absolute -right-10 -bottom-10 text-[12rem] opacity-[0.03] group-hover:opacity-[0.07] transition duration-700"></i>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-[30px] border bg-white/[0.01]" style="border-color: var(--theme-border)">
                    <i class="fa-solid fa-layer-group text-[var(--theme-primary)] mb-4"></i>
                    <h4 class="text-xs font-black uppercase mb-2 italic">Sinus Gest-Stock</h4>
                    <p class="text-[9px] opacity-50 uppercase tracking-widest">Logiciel SaaS de gestion de stock pour PME.</p>
                </div>
                <div class="p-6 rounded-[30px] border bg-white/[0.01]" style="border-color: var(--theme-border)">
                    <i class="fa-solid fa-robot text-blue-500 mb-4"></i>
                    <h4 class="text-xs font-black uppercase mb-2 italic">Auto-Mail AI</h4>
                    <p class="text-[9px] opacity-50 uppercase tracking-widest">Automatisation intelligente des réponses mails.</p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="p-8 rounded-[40px] border bg-white/[0.02]" style="border-color: var(--theme-border)">
                <h4 class="text-xs font-black uppercase mb-6 tracking-widest">Mes Projets Factory</h4>
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold opacity-40 uppercase">Dev Chatbot V1</span>
                        <span class="text-[8px] font-black text-yellow-500 uppercase tracking-widest">En cours</span>
                    </div>
                    <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-500" style="width: 65%"></div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold opacity-40 uppercase">SaaS Stock</span>
                        <span class="text-[8px] font-black text-green-500 uppercase tracking-widest">Terminé</span>
                    </div>
                    <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection