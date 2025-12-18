<?php

namespace Database\Seeders;

use App\Models\Article;

use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Factory::create('fr_FR');

        $titre = "Au clair de la lune";

        $texte = "Ah, Au clair de la lune, cette ballade intemporelle où l’on découvre que la première urgence, au XVIIIᵉ siècle, n’était ni la faim, ni la guerre, ni même la météo… mais un manque de bougie. Le héros, manifestement équipé d’une mémoire de poisson rouge, se retrouve plongé dans l’obscurité totale et décide d’aller sonner chez son voisin Pierrot, spécialiste incontesté de la gestion d’inventaire… enfin, c’est ce qu’il espère. Pierrot, bien sûr, dort. Car personne ne dort jamais dans une chanson, sauf quand on a besoin d’une bougie.<br />

Après quoi, la quête du luminaire devient soudain une tragicomédie du quotidien : on gratte, on cherche, on soupire… et on réalise que toute l'intrigue repose sur un objet disparu qui aurait pu être remplacé par absolument n’importe quoi. Une torche ? Une lanterne ? Une luciole motivée ? Non. Il faut une bougie. Et tant pis si l’on réveille tout le voisinage au passage.<br />

Cette chanson, finalement, est une sorte de tutoriel poétique sur le thème : “Comment créer du drame avec un accessoire à deux sous.” Et ça fonctionne encore aujourd’hui, car rien n’est plus universel que de chercher quelque chose dans le noir, de ne pas le trouver, et d’accuser un ami innocent au passage.<br />

Bref : une aventure nocturne minimaliste, un suspense à hauteur d’enfant, et une morale simple — mieux vaut vérifier sa réserve de bougies avant l’heure du coucher.<br />";

        $resume = "Un homme cherche désespérément une bougie dans la nuit et finit par réveiller tout son entourage pour résoudre un minuscule problème d’éclairage.";

        Article::create([
            'titre' => $titre,
            'resume' => $resume,
            'texte' => $texte,
            'image' => 'images/au-clair-de-la-lune.jpg',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 50,
            "user_id" => 1,
            "rythme_id" => 1,
            "accessibilite_id" => 3,
            "conclusion_id" => 1,
        ]);

        Article::create([
            'titre' => "Laissez la New Wave vous submerger",
            'resume' => "Les origines d’un style populaire des années 80 à redécouvrir.",
            'texte' => "La New Wave, ce mouvement musical unique qui a émergé dans les années 70 et qui s'est fait connaître grâce à de grands artistes comme David Bowie. Ce genre a révolutionné son époque avec un mélange de rock, d'électronique, de punk et d’autres mouvements proches de ces styles. Ce savant mélange donne des mélodies envoûtantes et dansantes qui coupent avec l’anarchisme du punk. Née dans le berceau du rock aux États-Unis et au Royaume-Uni et dans le reste de l’Europe comme avec une branche en Allemagne où sont apparus des styles tels que  la Neue Deutsche Welle ou NDW à qui appartiennent des groupes comme DAF ou Der Pan. Cette musique permet une fluidité dans l’expression des artistes, permettant des représentations plus queer avec des corps plus androgynes et des codes de genres échangés. Permettant à la jeunesse une libération de ses codes. Des thèmes qui sont, d’ailleurs, encore abordés aujourd'hui et toujours aussi importants. Ce tsunami qu’a été la new wave a été une vague de joie dans le cœur des gens avec des titres iconiques tels que “Jumping Japanese” de The Vapor, “Good Time Roll” de The Cars ou encore “Save It Later” de The Bists. Au-delà de son impact musical, la New Wave a également été un vrai chamboulement pour l'expression artistique et la libération sociale. L'esthétique de la New Wave, avec ses couleurs vives, ses coupes de cheveux audacieuses et son maquillage extravagant, a contribué à créer une identité visuelle forte et reconnaissable, remettant en question les normes de l’époque. L'influence de la New Wave s'est étendue bien au-delà de la musique. Elle a imprégné la mode, le cinéma, l'art et la culture populaire. Des réalisateurs, comme Jean-Luc Godard, ont intégré la musique New Wave dans leurs films. Ce mouvement musical a ouvert la voie à de nouvelles formes d'expression artistique et a encouragé la diversité et l'inclusion. Elle a permis, également, aux artistes de s'affranchir des conventions et d'explorer de nouvelles identités. ",
            'image' => 'images/au-clair-de-la-lune.jpg',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 0,
            "user_id" => 1,
            "rythme_id" => 3,
            "accessibilite_id" => 4,
            "conclusion_id" => 3,
        ]);

        Article::create([
            'titre' => "Un style futuriste qui se fait vieux",
            'resume' => "Un style dont la popularité est en déclin.",
            'texte' => "La New Wave se voulait moderne, audacieuse, tournée vers l’avenir. Pourtant, avec le recul, elle apparaît aujourd’hui comme un mouvement solidement figé dans les années 80, au point que son ambition futuriste semble presque ironique. Ce n’est pas une remise en cause de la créativité des artistes, mais plutôt une critique d’un style qui a rapidement atteint ses propres limites. L’un des principaux reproches de la New Wave réside dans son usage massif des synthétiseurs. À l’époque, ces instruments représentaient une révolution technologique. Mais à force de privilégier les textures électroniques froides et les boîtes à rythmes répétitives, le genre a souvent sacrifié la profondeur musicale au profit de la nouveauté. Les arrangements, parfois minimalistes à l’excès, finissent par se ressembler et donner une impression de standardisation sonore. Cette uniformité se retrouve également dans le rythme. Beaucoup de morceaux New Wave reposent sur des structures simples, mécaniques, presque rigides. Ce choix esthétique, cohérent avec une vision futuriste, devient toutefois lassant lorsqu’il se répète sans réelle prise de risque. L’expérimentation annoncée se transforme alors en formule. La culture visuelle du genre accentue encore ce sentiment. Entre coiffures exagérées, clips ultra-stylisés et poses étudiées, l’image prend souvent le pas sur la musique. La New Wave donne parfois l’impression d’un mouvement plus soucieux de son apparence que de son propos artistique, renforçant ainsi certains clichés. Enfin, les thèmes abordés — l’évasion, la légèreté, une forme de détachement émotionnel — participent à cette sensation de superficialité. Là où d’autres courants de la même époque cherchaient la rupture ou la contestation, la New Wave choisissait souvent le confort et l’esthétique. En définitive, la New Wave reste un témoignage intéressant de son temps, mais son héritage souffre d’un enfermement stylistique. Un futur imaginé… qui n’a pas su vieillir.",
            'image' => 'images/au-clair-de-la-lune.jpg',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 0,
            "user_id" => 1,
            "rythme_id" => 3,
            "accessibilite_id" => 4,
            "conclusion_id" => 3,
        ]);

        for($i = 1; $i <= 50; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "images/article$i.png",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(1, 50),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);
    }
}
