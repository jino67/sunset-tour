{{--
    Page autonome, volontairement.

    Une erreur 500 signifie souvent que la base, le cache ou la configuration
    sont en panne. Passer par le layout du site reviendrait à rejouer les
    requêtes qui viennent d'échouer, et le visiteur n'aurait qu'un écran blanc.
    Donc : aucun layout, aucune requête, aucun asset compilé. Les couleurs de
    la marque sont écrites en dur ici, c'est le seul endroit du projet où
    c'est justifié.
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Une erreur est survenue | Sunset Tour</title>
    <link rel="icon" type="image/png" href="/media/images/favicon.png">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #121212;
            color: #ffffff;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            text-align: center;
        }
        .bloc { max-width: 34rem; }
        .code {
            margin: 0;
            font-size: clamp(4rem, 14vw, 6rem);
            font-weight: 700;
            line-height: 1;
            color: #ffd60a;
        }
        h1 { margin: 1.5rem 0 0; font-size: clamp(1.5rem, 5vw, 2rem); font-weight: 700; }
        p { margin: 1rem 0 0; line-height: 1.6; color: rgba(255, 255, 255, 0.72); }
        .marque {
            margin: 0 0 2.5rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #ffc300;
        }
        .actions { margin-top: 2.25rem; display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; }
        a {
            display: inline-block;
            padding: 0.85rem 1.75rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
        }
        .principal { background: linear-gradient(90deg, #ffc300, #ffd60a); color: #121212; }
        .secondaire { border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff; }
        .contact { margin-top: 2.5rem; font-size: 0.8rem; color: rgba(255, 255, 255, 0.45); }
        .contact a { padding: 0; border: 0; color: #ffd60a; font-weight: 500; }
    </style>
</head>
<body>
    <div class="bloc">
        <p class="marque">Sunset Tour</p>

        <p class="code">500</p>
        <h1>Le site a rencontré un problème</h1>
        <p>
            L'incident est de notre côté, pas du vôtre. Notre équipe en est informée.
            Réessayez dans quelques instants.
        </p>

        <div class="actions">
            <a class="principal" href="/">Retour à l'accueil</a>
            <a class="secondaire" href="/contact">Nous contacter</a>
        </div>

        <p class="contact">
            Besoin de réserver tout de suite ?
            <a href="tel:+2252735957572">+225 27 35 95 75 72</a>
        </p>
    </div>
</body>
</html>
