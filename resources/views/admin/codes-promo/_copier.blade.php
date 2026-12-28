{{-- Copie d'un lien dans le presse-papiers ; repli par champ temporaire hors contexte sécurisé. --}}
<script>
    document.querySelectorAll('[data-copier]').forEach((bouton) => {
        bouton.addEventListener('click', async () => {
            const texte = bouton.dataset.copier;
            const libelle = bouton.textContent;
            try {
                await navigator.clipboard.writeText(texte);
            } catch {
                const champ = document.createElement('textarea');
                champ.value = texte;
                champ.style.position = 'fixed';
                champ.style.opacity = '0';
                document.body.appendChild(champ);
                champ.select();
                document.execCommand('copy');
                champ.remove();
            }
            bouton.textContent = 'Lien copié';
            setTimeout(() => { bouton.textContent = libelle; }, 1800);
        });
    });
</script>
