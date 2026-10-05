<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => Categorie::where('slug', $slug)->value('id');

        $articles = [
            [
                'titre' => '7 endroits à découvrir sur la lagune Ébrié',
                'categorie' => 'destinations',
                'image' => 'croisieres/image00002.webp',
                'chapo' => "Découvrez les lieux incontournables accessibles lors d'une balade sur la lagune d'Abidjan.",
                'a_la_une' => true,
                'jours' => 2,
                'contenu' => '<div>La lagune Ébrié déroule un chapelet d\'îles, de villages et de criques à deux pas d\'Abidjan. Voici sept escales à ne pas manquer lors de votre prochaine croisière au fil de l\'eau.</div>'
                    .'<h2>1. L\'Île Boulay</h2><div>À quelques minutes du Plateau, l\'Île Boulay aligne plages tranquilles et cocotiers. L\'escale parfaite pour une pause baignade loin de l\'agitation de la ville.</div>'
                    .'<h2>2. La Baie des Milliardaires</h2><div>Bordée de villas spectaculaires, cette baie se contemple depuis l\'eau, idéalement à l\'heure dorée du coucher de soleil.</div>'
                    .'<h2>3. Jacqueville</h2><div>Entre lagune et océan, Jacqueville mêle traditions locales, cocoteraies et douceur du littoral, un condensé de la côte ivoirienne.</div>'
                    .'<h2>4. Assinie</h2><div>Plus à l\'est, Assinie offre des eaux larges où la lagune rejoint l\'Atlantique : l\'appel du grand large.</div>'
                    .'<h2>5. Les villages lacustres</h2><div>Le long des berges, les villages de pêcheurs rythment la vie de la lagune : pirogues, séchoirs et petits marchés au bord de l\'eau.</div>'
                    .'<h2>6. Le Canal de Vridi</h2><div>Ouvrage emblématique reliant la lagune à l\'océan, le canal de Vridi raconte l\'histoire maritime d\'Abidjan.</div>'
                    .'<h2>7. Le coucher de soleil au large de Cocody</h2><div>Le clou du spectacle : la skyline d\'Abidjan qui s\'embrase quand le soleil plonge dans la lagune. Un moment que l\'on n\'oublie pas.</div>'
                    .'<div>Prêt à embarquer ? Nos croisières festives vous emmènent à la rencontre de ces trésors, entre musique, saveurs locales et lumière dorée.</div>',
            ],
            [
                'titre' => 'Que emporter pour une croisière au coucher du soleil ?',
                'categorie' => 'conseils-guides',
                'image' => 'croisieres/image00004.webp',
                'chapo' => 'Notre petite check-list pour profiter pleinement de votre sortie sur la lagune.',
                'jours' => 6,
                'contenu' => '<div>Une sortie réussie sur la lagune se prépare un minimum. Voici de quoi profiter pleinement de votre croisière au coucher du soleil.</div>'
                    .'<h2>Une petite laine</h2><div>Sur l\'eau, la brise fraîchit dès que le soleil descend. Un vêtement léger fait toute la différence en fin de soirée.</div>'
                    .'<h2>De quoi immortaliser l\'instant</h2><div>Téléphone chargé ou appareil photo : la lumière dorée sur la lagune offre des clichés inoubliables.</div>'
                    .'<h2>Une tenue confortable</h2><div>Privilégiez des vêtements dans lesquels vous vous sentez à l\'aise pour danser et profiter du buffet à volonté.</div>'
                    .'<blockquote>Le reste (musique, boissons, ambiance), c\'est nous qui nous en occupons.</blockquote>',
            ],
            [
                'titre' => 'Privatiser un bateau pour un anniversaire : le guide',
                'categorie' => 'evenements',
                'image' => 'flotte/bateau-55-places.webp',
                'chapo' => 'De la taille du bateau à l\'animation, tout ce qu\'il faut savoir pour une privatisation réussie.',
                'jours' => 11,
                'contenu' => '<div>Un anniversaire sur l\'eau, ça change tout. Voici comment organiser une privatisation réussie avec Sunset Tour.</div>'
                    .'<h2>Choisir la bonne embarcation</h2><div>De l\'intimiste au grand double-pont pouvant accueillir jusqu\'à 60 invités, chaque bateau a son ambiance. On vous aide à choisir selon le nombre de convives.</div>'
                    .'<h2>Composer la soirée</h2><div>DJ, décoration, restauration sur mesure : la privatisation se façonne autour de votre thème et de vos envies.</div>'
                    .'<h2>Réserver au bon moment</h2><div>Les week-ends partent vite. Prévoyez votre demande quelques semaines à l\'avance pour garantir votre date.</div>',
            ],
        ];

        foreach ($articles as $a) {
            // Temps de lecture calculé ici (les événements de modèle sont désactivés au seeding).
            preg_match_all('/\p{L}+/u', strip_tags($a['contenu']), $mots);

            Article::updateOrCreate(
                ['slug' => Str::slug($a['titre'])],
                [
                    'titre' => $a['titre'],
                    'categorie_id' => $cat($a['categorie']),
                    'image' => $a['image'],
                    'chapo' => $a['chapo'],
                    'contenu' => $a['contenu'],
                    'temps_lecture' => max(1, (int) ceil(count($mots[0]) / 200)),
                    'auteur' => 'Sunset Tour',
                    'a_la_une' => $a['a_la_une'] ?? false,
                    'publie' => true,
                    'date_publication' => now()->subDays($a['jours']),
                ]
            );
        }
    }
}
