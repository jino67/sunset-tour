@extends('layouts.dashboard-layout')

@section('content')
<div class="p-8 md:p-12">
    <header class="mb-12">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="text-4xl font-black uppercase tracking-tighter italic">Tech <span style="color: var(--theme-primary)">Academy</span></h2>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] opacity-40 mt-2 italic">Apprendre par la pratique (Learn by Making)</p>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-[9px] font-black uppercase opacity-30">Progression Globale</p>
                <div class="w-32 h-1 bg-white/10 mt-2 rounded-full overflow-hidden">
                    <div class="h-full bg-[var(--theme-primary)]" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex space-x-4 mb-10 overflow-x-auto pb-2">
        <button class="px-6 py-2 rounded-full bg-[var(--theme-primary)] text-white text-[9px] font-black uppercase tracking-widest">Tous les modules</button>
        <button class="px-6 py-2 rounded-full bg-white/5 border border-white/10 text-[9px] font-black uppercase tracking-widest opacity-50 hover:opacity-100 transition">Électronique</button>
        <button class="px-6 py-2 rounded-full bg-white/5 border border-white/10 text-[9px] font-black uppercase tracking-widest opacity-50 hover:opacity-100 transition">Intelligence Artificielle</button>
        <button class="px-6 py-2 rounded-full bg-white/5 border border-white/10 text-[9px] font-black uppercase tracking-widest opacity-50 hover:opacity-100 transition">Robotique</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <div class="group relative rounded-[40px] border overflow-hidden transition-all hover:scale-[1.02]" style="border-color: var(--theme-border); background: rgba(255,255,255,0.01)">
            <div class="h-48 bg-gradient-to-br from-gray-900 to-black p-8 flex items-center justify-center relative">
                <i class="fa-solid fa-bolt-lightning text-6xl opacity-20 group-hover:scale-110 transition duration-500" style="color: var(--theme-primary)"></i>
                <div class="absolute top-6 left-6 px-3 py-1 bg-[var(--theme-primary)] text-[8px] font-black uppercase rounded-full text-white">Niveau Maker</div>
            </div>
            <div class="p-8">
                <h3 class="text-xl font-black uppercase mb-2">Arduino & Domotique</h3>
                <p class="text-[10px] opacity-50 leading-relaxed uppercase tracking-widest mb-6">Contrôlez votre environnement par le code et les capteurs.</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/5">
                    <span class="text-[9px] font-black opacity-30 uppercase tracking-widest">12 Chapitres</span>
                    <a href="#" class="px-4 py-2 bg-white/5 hover:bg-[var(--theme-primary)] text-[9px] font-black uppercase rounded-lg transition-all">Démarrer</a>
                </div>
            </div>
        </div>

        <div class="group relative rounded-[40px] border overflow-hidden transition-all hover:scale-[1.02]" style="border-color: var(--theme-border); background: rgba(255,255,255,0.01)">
            <div class="h-48 bg-gradient-to-br from-gray-900 to-black p-8 flex items-center justify-center relative">
                <i class="fa-solid fa-robot text-6xl opacity-20 group-hover:scale-110 transition duration-500 text-blue-500"></i>
                <div class="absolute top-6 left-6 px-3 py-1 bg-blue-600 text-[8px] font-black uppercase rounded-full text-white">Niveau Digital</div>
            </div>
            <div class="p-8">
                <h3 class="text-xl font-black uppercase mb-2">Ingénierie de Prompt</h3>
                <p class="text-[10px] opacity-50 leading-relaxed uppercase tracking-widest mb-6">Maîtrisez les LLMs pour automatiser vos tâches quotidiennes.</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/5">
                    <span class="text-[9px] font-black opacity-30 uppercase tracking-widest">8 Chapitres</span>
                    <a href="#" class="px-4 py-2 bg-white/5 hover:bg-[var(--theme-primary)] text-[9px] font-black uppercase rounded-lg transition-all">Démarrer</a>
                </div>
            </div>
        </div>

        <div class="group relative rounded-[40px] border overflow-hidden transition-all hover:scale-[1.02]" style="border-color: var(--theme-border); background: rgba(255,255,255,0.01)">
            <div class="h-48 bg-gradient-to-br from-gray-900 to-black p-8 flex items-center justify-center relative">
                <i class="fa-solid fa-cube text-6xl opacity-20 group-hover:scale-110 transition duration-500 text-emerald-500"></i>
                <div class="absolute top-6 left-6 px-3 py-1 bg-emerald-600 text-[8px] font-black uppercase rounded-full text-white">Niveau Pro</div>
            </div>
            <div class="p-8">
                <h3 class="text-xl font-black uppercase mb-2">Impression 3D & Boitiers</h3>
                <p class="text-[10px] opacity-50 leading-relaxed uppercase tracking-widest mb-6">Concevez des coques professionnelles pour vos circuits électroniques.</p>
                <div class="flex justify-between items-center pt-6 border-t border-white/5">
                    <span class="text-[9px] font-black opacity-30 uppercase tracking-widest">15 Chapitres</span>
                    <a href="#" class="px-4 py-2 bg-white/5 hover:bg-[var(--theme-primary)] text-[9px] font-black uppercase rounded-lg transition-all">Démarrer</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection