@extends('layouts.app')

@section('title', 'SINUS GROUP — Accueil')
@section('meta_description', 'SINUS GROUP accompagne les entrepreneurs, créateurs, dirigeants et organisations à passer au niveau supérieur en Afrique de l\'Ouest.')

@section('styles')
<style>
/* ===== HERO ===== */
.hero {
    min-height: calc(100vh - 72px);
    display: flex;
    align-items: center;
    padding: 5rem 2rem;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    top: -200px; right: -200px;
    width: 700px; height: 700px;
    background: radial-gradient(circle, rgba(199,0,23,0.04) 0%, transparent 70%);
    pointer-events: none;
}
.hero::after {
    content: '';
    position: absolute;
    bottom: -100px; left: -100px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(22,65,148,0.04) 0%, transparent 70%);
    pointer-events: none;
}
.hero-container {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
}
.hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(199,0,23,0.06);
    color: var(--rouge);
    padding: 0.4rem 1rem;
    border-radius: 100px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}
.hero-tag::before { content: '◆'; font-size: 0.5rem; }
.hero-headline {
    font-size: clamp(2.4rem, 5vw, 4rem);
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}
.hero-headline .rouge { color: var(--rouge); }
.hero-headline .bleu { color: var(--bleu); }
.hero-sub {
    font-size: 1.1rem;
    color: var(--texte-light);
    line-height: 1.7;
    margin-bottom: 2.5rem;
    max-width: 520px;
}
.hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
.hero-side {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
.hero-stat-card {
    background: white;
    border: 1px solid rgba(0,0,0,0.07);
    border-radius: 16px;
    padding: 1.5rem 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}
.hero-stat-card:hover { transform: translateX(6px); box-shadow: 0 12px 40px rgba(0,0,0,0.09); }
.hero-stat-icon {
    font-size: 2rem;
    width: 56px; height: 56px;
    background: #f5f5f5;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.hero-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 900;
    color: var(--bleu);
    line-height: 1;
}
.hero-stat-txt { font-size: 0.85rem; color: var(--texte-light); }

/* ===== PROBLEME ===== */
.probleme-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
}
.pb-card {
    background: white;
    border: 1px solid rgba(0,0,0,0.07);
    border-left: 4px solid var(--rouge);
    border-radius: 0 16px 16px 0;
    padding: 2rem;
    transition: all 0.3s;
}
.pb-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 48px rgba(0,0,0,0.07);
    border-left-color: var(--bleu);
}
.pb-card p { font-size: 0.95rem; line-height: 1.7; color: var(--texte-light); }
.liaison {
    text-align: center;
    margin-top: 3rem;
    font-size: 1.05rem;
    color: var(--bleu);
    font-style: italic;
    font-family: 'Playfair Display', serif;
}

/* ===== APPROCHE ===== */
.piliers { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 3rem; }
.pilier {
    padding: 2.5rem 2rem;
    border-radius: 20px;
    background: white;
    border: 1px solid rgba(0,0,0,0.06);
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
}
.pilier:hover { transform: translateY(-6px); box-shadow: 0 24px 56px rgba(0,0,0,0.08); }
.pilier-num {
    font-family: 'Playfair Display', serif;
    font-size: 5rem;
    font-weight: 900;
    color: var(--rouge);
    opacity: 0.12;
    position: absolute;
    top: -0.5rem; right: 1rem;
    line-height: 1;
    pointer-events: none;
}
.pilier h3 { font-size: 1.1rem; color: var(--bleu); margin-bottom: 1rem; position: relative; }
.pilier p { font-size: 0.9rem; color: var(--texte-light); line-height: 1.7; position: relative; }

/* ===== OFFRES GRID ===== */
.offres-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
}
.offre-card {
    background: white;
    border: 1px solid rgba(0,0,0,0.07);
    border-radius: 16px;
    padding: 1.75rem;
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
}
.offre-card:hover { transform: translateY(-5px); box-shadow: 0 20px 48px rgba(0,0,0,0.09); border-color: var(--rouge); }
.offre-icon { font-size: 1.8rem; }
.offre-nom { font-weight: 800; font-size: 0.9rem; letter-spacing: 0.04em; color: var(--bleu); }
.offre-pour { font-size: 0.78rem; color: var(--texte-light); }
.offre-resout { font-size: 0.83rem; color: var(--texte); line-height: 1.5; }
.offre-arrow { margin-top: auto; color: var(--rouge); font-size: 0.85rem; font-weight: 600; }

/* ===== STATS BAND ===== */
.stats-band { background: var(--bleu); padding: 5rem 2rem; }
.stats-inner { max-width: 1100px; margin: 0 auto; }
.stats-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 2rem;
    margin-top: 2.5rem;
}
.stat-item { text-align: center; }
.stat-item .num {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    font-weight: 900;
    color: white;
    display: block;
}
.stat-item .label { font-size: 0.82rem; color: rgba(255,255,255,0.65); margin-top: 0.4rem; }

/* ===== CTA BAND ===== */
.cta-band { background: var(--bleu); padding: 6rem 2rem; text-align: center; }
.cta-band h2 { font-size: clamp(2rem, 4vw, 3rem); color: white; margin-bottom: 1.5rem; }
.cta-band p { color: rgba(255,255,255,0.8); font-size: 1.05rem; max-width: 600px; margin: 0 auto 2.5rem; line-height: 1.7; }
.btn-white { background: white; color: var(--rouge) !important; }
.btn-white:hover { background: #f5f5f5 !important; transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.2); }

/* ===== PARTENAIRES ===== */
.partenaires-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
    margin-top: 2.5rem;
}
.partenaire-badge {
    background: white;
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 10px;
    padding: 0.6rem 1.2rem;
    font-size: 0.82rem;
    font-weight: 600;
    color: #888;
    transition: all 0.2s;
}
.partenaire-badge:hover { color: var(--bleu); border-color: var(--bleu); background: rgba(22,65,148,0.04); }

@media (max-width: 1024px) {
    .hero-container { grid-template-columns: 1fr; }
    .hero-side { display: none; }
    .piliers, .offres-grid { grid-template-columns: repeat(2, 1fr); }
    .stats-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
    .probleme-grid { grid-template-columns: 1fr; }
    .piliers, .offres-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
@endsection

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-container">
        <div>
            <div class="hero-tag">Hub de transformation · Afrique de l'Ouest</div>
            <h1 class="hero-headline">
                <span class="rouge">En Afrique, on ne manque pas de talent.</span><br>
                <span class="bleu">On manque de méthode pour le transformer en résultats.</span>
            </h1>
            <p class="hero-sub">SINUS GROUP accompagne les entrepreneurs, créateurs, talents, dirigeants et organisations à passer à un niveau supérieur — avec des méthodes et outils construits pour nos réalités.</p>
            <div class="hero-btns">
                <a href="{{ route('commencer') }}" class="btn-cta">Démarrer mon diagnostic CAP CLARTÉ 360°</a>
                <a href="{{ route('offres') }}" class="btn-outline">Découvrir nos offres</a>
            </div>
        </div>
        <div class="hero-side">
            <div class="hero-stat-card fade-up">
                <div class="hero-stat-icon">🎓</div>
                <div>
                    <div class="hero-stat-num">300+</div>
                    <div class="hero-stat-txt">Professionnels formés et accompagnés</div>
                </div>
            </div>
            <div class="hero-stat-card fade-up">
                <div class="hero-stat-icon">🏛️</div>
                <div>
                    <div class="hero-stat-num">12+</div>
                    <div class="hero-stat-txt">Institutions partenaires de référence</div>
                </div>
            </div>
            <div class="hero-stat-card fade-up">
                <div class="hero-stat-icon">📚</div>
                <div>
                    <div class="hero-stat-num">52</div>
                    <div class="hero-stat-txt">Formations au catalogue</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROBLÈME -->
<section class="section bg-light">
    <div class="container">
        <span class="section-label fade-up">Vous vous reconnaissez ?</span>
        <h2 class="section-title fade-up">Vous vous reconnaissez dans l'une de ces situations ?</h2>
        <div class="probleme-grid">
            @foreach([
                'Vous avancez, mais sans cap clair. Vous avez des idées, des projets, de l\'énergie — mais pas de boussole pour prioriser. Résultat : beaucoup d\'efforts, peu de traction.',
                'Votre activité tourne, mais les revenus restent irréguliers. Vous vendez bien quand vous êtes là. Mais le système ne tient pas sans vous.',
                'Vous dirigez une organisation qui fait du bon travail — mais peinez à en démontrer la valeur. Vos bailleurs, partenaires et clients ne voient pas toujours ce que vous créez réellement.',
                'Vous voulez grandir, accéder à de nouveaux marchés, structurer votre équipe — mais sans une méthode claire, vous risquez de vous éparpiller.',
            ] as $bloc)
            <div class="pb-card fade-up">
                <p>{{ $bloc }}</p>
            </div>
            @endforeach
        </div>
        <p class="liaison fade-up">Si vous vous êtes reconnu dans l'une de ces situations, vous êtes exactement là où nous intervenons.</p>
    </div>
</section>

<!-- APPROCHE -->
<section class="section">
    <div class="container">
        <span class="section-label fade-up">Notre approche</span>
        <h2 class="section-title fade-up">Ce qui nous distingue</h2>
        <div class="piliers">
            <div class="pilier fade-up">
                <div class="pilier-num">01</div>
                <h3>Clarté avant l'action</h3>
                <p>Avant de vous proposer quoi que ce soit, nous comprenons où vous en êtes réellement. Pas de programme générique. Pas de solution importée. Un diagnostic honnête, puis une feuille de route construite pour vous.</p>
            </div>
            <div class="pilier fade-up">
                <div class="pilier-num">02</div>
                <h3>Méthodes ancrées dans nos réalités</h3>
                <p>Nos outils, nos exemples, nos cas pratiques viennent d'ici. Ouagadougou, Abidjan, Dakar, Bamako. L'Afrique de l'Ouest n'est pas un terrain d'expérimentation — c'est notre terrain de jeu.</p>
            </div>
            <div class="pilier fade-up">
                <div class="pilier-num">03</div>
                <h3>Des livrables, pas des promesses</h3>
                <p>Chaque programme se clôture par un résultat concret : plan d'action, outil opérationnel, stratégie documentée, équipe formée. Pas des slides oubliés dans un tiroir. Du concret activable dès la semaine suivante.</p>
            </div>
        </div>
    </div>
</section>

<!-- OFFRES -->
<section class="section bg-light">
    <div class="container">
        <span class="section-label fade-up">Architecture complète</span>
        <h2 class="section-title fade-up">Une architecture pensée pour chaque étape de votre parcours.</h2>
        <p class="section-sub fade-up">Peu importe où vous en êtes, il existe une offre SINUS GROUP pensée pour votre situation. Tout commence par un diagnostic.</p>

        <div class="offres-grid">
            @foreach($offres as $offre)
            <a href="{{ route('offre.detail', $offre['slug']) }}" class="offre-card fade-up">
                <div class="offre-icon">{{ $offre['icone'] }}</div>
                <div class="offre-nom">{{ $offre['nom'] }}</div>
                <div class="offre-pour">{{ $offre['pour_qui'] }}</div>
                <div class="offre-arrow">Découvrir →</div>
            </a>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:3rem;">
            <a href="{{ route('offres') }}" class="btn-cta">Voir toutes nos offres</a>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-band">
    <div class="stats-inner">
        <h2 style="color:white;font-size:clamp(1.8rem,3vw,2.5rem);opacity:0.9;" class="fade-up">SINUS GROUP en chiffres</h2>
        <div class="stats-grid">
            @foreach([
                ['52', 'Formations au catalogue'],
                ['9', 'Offres signatures'],
                ['6', 'Segments de bénéficiaires'],
                ['300+', 'Professionnels accompagnés'],
                ['12+', 'Institutions partenaires'],
                ['1', 'Écosystème panafricain'],
            ] as [$num, $label])
            <div class="stat-item fade-up">
                <span class="num">{{ $num }}</span>
                <span class="label">{{ $label }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PARTENAIRES -->
<section class="section">
    <div class="container" style="text-align:center;">
        <span class="section-label fade-up">Ils nous font confiance</span>
        <h2 class="section-title fade-up">Des institutions qui comptent. Des résultats qui parlent.</h2>
        <div class="partenaires-strip">
            @foreach(['Gouvernement BF', 'UNHCR', 'Union Européenne', 'GIZ', 'WaterAid', 'Enabel', 'ONEA', 'ISTIC', 'UJKZ', 'Neer Tamba', 'PAPFA', 'CEAC-FOREM'] as $p)
            <div class="partenaire-badge fade-up">{{ $p }}</div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="cta-band">
    <h2 class="fade-up">Votre transformation commence ici.</h2>
    <p class="fade-up">Tout part d'une conversation de 45 minutes. Sans engagement, sans pression. Nous identifions où vous en êtes, ce qui vous freine réellement, et par quoi commencer. Vous décidez de la suite.</p>
    <a href="{{ route('commencer') }}" class="btn-cta btn-white fade-up">Réserver mon diagnostic CAP CLARTÉ 360° →</a>
</section>

@endsection
