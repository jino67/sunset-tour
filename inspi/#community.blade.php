@extends('layouts.dashboard-layout')

@section('content')
<div class="p-8 md:p-12">
    <header class="mb-12">
        <h2 class="text-4xl font-black uppercase tracking-tighter italic">
            Sinus <span style="color: var(--theme-primary)">Community</span>
        </h2>
        <div class="flex items-center space-x-4 mt-2">
            <span class="h-[1px] w-12" style="background: var(--theme-primary)"></span>
            <p class="text-[10px] font-black uppercase tracking-[0.4em] opacity-40">Collaborer & Partager l'innovation</p>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 rounded-[30px] border bg-white/[0.01]" style="border-color: var(--theme-border)">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-[var(--theme-primary)] flex items-center justify-center font-bold text-xs text-white">JD</div>
                    <div>
                        <p class="text-[10px] font-black uppercase">Jean Dupont</p>
                        <p class="text-[8px] opacity-40">Il y a 2 heures • #Arduino #Robotique</p>
                    </div>
                </div>
                <p class="text-xs uppercase tracking-wide opacity-80 leading-relaxed">
                    Je viens de terminer mon premier prototype de station météo connectée ! Si quelqu'un veut jeter un oeil au code sur la Factory...
                </p>
                <div class="mt-6 flex space-x-4 border-t border-white/5 pt-4">
                    <button class="text-[9px] font-black uppercase opacity-40 hover:opacity-100 transition"><i class="fa-regular fa-heart mr-1"></i> 24</button>
                    <button class="text-[9px] font-black uppercase opacity-40 hover:opacity-100 transition"><i class="fa-regular fa-comment mr-1"></i> 8</button>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="p-8 rounded-[40px] border bg-[var(--theme-primary)]/5" style="border-color: var(--theme-primary)">
                <h4 class="text-[10px] font-black uppercase mb-4 tracking-widest">Hackathon à venir</h4>
                <p class="text-xl font-black uppercase italic mb-2">AgriTech 2024</p>
                <p class="text-[9px] opacity-60 uppercase mb-6">Ouagadougou • 15 Octobre</p>
                <button class="w-full py-3 bg-white text-black text-[9px] font-black uppercase rounded-xl">S'inscrire</button>
            </div>
        </div>
    </div>
</div>
@endsection