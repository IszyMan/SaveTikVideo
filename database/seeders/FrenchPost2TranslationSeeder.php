<?php

namespace Database\Seeders;

use App\Models\CategoryTranslation;
use App\Models\PostBlockTranslation;
use App\Models\PostTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FrenchPost2TranslationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | French Category Translation
            |--------------------------------------------------------------------------
            */

            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'fr',
                ],
                [
                    'name' => 'Guides de téléchargement TikTok',

                    'slug' => 'guides-telechargement-tiktok',

                    'description' =>
                        'Découvrez comment télécharger vos vidéos TikTok préférées en ligne sans filigrane grâce à des guides simples et détaillés. Retrouvez des tutoriels, des conseils, des solutions aux problèmes courants et les dernières méthodes pour enregistrer des vidéos TikTok en qualité HD sur Android, iPhone, Windows et Mac.',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | French Post Translation
            |--------------------------------------------------------------------------
            */

            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'fr',
                ],
                [
                    'title' =>
                        'Comment télécharger des vidéos TikTok sans filigrane (Guide 2026)',

                    'slug' =>
                        'comment-telecharger-videos-tiktok-sans-filigrane',

                    'excerpt' =>
                        'TikTok est devenu l’une des plateformes les plus populaires au monde pour partager des vidéos courtes. Qu’il s’agisse d’un tutoriel de cuisine, de contenu éducatif, d’inspiration de voyage, d’humour ou de techniques de montage créatives, il peut être utile d’enregistrer une vidéo pour la regarder hors ligne ou la consulter plus tard.',

                    'meta_title' =>
                        'Comment télécharger une vidéo TikTok sans filigrane (2026)',

                    'meta_description' =>
                        'Découvrez comment télécharger gratuitement des vidéos TikTok sans filigrane en 2026 avec SaveTikVideo sur Android, iPhone, Windows et Mac.',

                    'meta_keywords' =>
                        'télécharger vidéo TikTok, télécharger TikTok sans filigrane, téléchargement TikTok, vidéo TikTok sans filigrane, SaveTikVideo',

                    'featured_image_alt' =>
                        'Guide pour télécharger des vidéos TikTok sans filigrane',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | French Block Translations
            |--------------------------------------------------------------------------
            */

            $blocks = [

                3 => [
                    'content' =>
                        'Une question fréquente des utilisateurs est : <b>Comment télécharger des vidéos TikTok sans filigrane ?</b>',
                    'image_alt' => null,
                ],

                4 => [
                    'content' =>
                        'Ce guide vous explique tout ce que vous devez savoir, notamment comment télécharger des vidéos TikTok accessibles au public, quels appareils sont compatibles, les aspects liés aux droits d’utilisation et comment obtenir la meilleure qualité disponible avec <a href="https://savetikvideo.com/fr/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],

                5 => [
                    'content' =>
                        'Qu’est-ce qu’un filigrane TikTok ?',
                    'image_alt' => null,
                ],

                6 => [
                    'content' =>
                        'Un filigrane TikTok est une petite superposition animée qui affiche le logo TikTok et le nom d’utilisateur du créateur sur les vidéos téléchargées. Lorsque vous enregistrez une vidéo directement depuis l’application TikTok, ce filigrane est ajouté automatiquement.',
                    'image_alt' => null,
                ],

                7 => [
                    'content' =>
                        'Le filigrane permet d’identifier la source originale du contenu et d’attribuer la création à son auteur. Cependant, de nombreux utilisateurs préfèrent enregistrer les vidéos sans filigrane pour les regarder hors ligne à titre personnel, les utiliser dans des présentations ou des recherches, à des fins éducatives, ou simplement profiter d’un affichage plus épuré.',
                    'image_alt' => null,
                ],

                8 => [
                    'content' =>
                        'Gardez à l’esprit que la suppression d’un filigrane ne transfère pas la propriété du contenu. La vidéo appartient toujours à son créateur d’origine.',
                    'image_alt' => null,
                ],

                9 => [
                    'content' =>
                        'Pourquoi télécharger des vidéos sans filigrane ?',
                    'image_alt' => null,
                ],

                10 => [
                    'content' =>
                        'Il existe plusieurs raisons légitimes pour lesquelles les utilisateurs recherchent des téléchargements sans filigrane.',
                    'image_alt' => null,
                ],

                11 => [
                    'content' =>
                        'Une expérience de visionnage plus épurée.<br>
                        Une meilleure qualité pour le visionnage personnel hors ligne.<br>
                        Une consultation plus facile des tutoriels et des vidéos éducatives.<br>
                        Une apparence plus professionnelle lors de l’examen de contenu en interne.<br>
                        Un stockage pratique pour une consultation ultérieure.',
                    'image_alt' => null,
                ],

                12 => [
                    'content' =>
                        'SaveTikVideo vous permet de télécharger rapidement des vidéos TikTok accessibles au public, sans installer de logiciel ni créer de compte.',
                    'image_alt' => null,
                ],

                13 => [
                    'content' =>
                        'Guide étape par étape',
                    'image_alt' => null,
                ],

                14 => [
                    'content' =>
                        'Télécharger une vidéo TikTok sans filigrane est simple.',
                    'image_alt' => null,
                ],

                15 => [
                    'content' =>
                        'Étape 1 : copiez le lien de la vidéo TikTok',
                    'image_alt' => null,
                ],

                /*
                |--------------------------------------------------------------------------
                | Image Block 16
                |--------------------------------------------------------------------------
                */

                16 => [
                    'content' => null,

                    'image_alt' =>
                        'Copier le lien d’une vidéo TikTok',
                ],

                17 => [
                    'content' =>
                        'Ouvrez TikTok et recherchez la vidéo que vous souhaitez télécharger.<br><br>
                        Appuyez sur le bouton Partager, puis choisissez Copier le lien.',
                    'image_alt' => null,
                ],

                18 => [
                    'content' =>
                        'Étape 2 : accédez à SaveTikVideo',
                    'image_alt' => null,
                ],

                19 => [
                    'content' =>
                        'Ouvrez votre navigateur et accédez à <a href="https://savetikvideo.com/fr/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],

                /*
                |--------------------------------------------------------------------------
                | Image Block 20
                |--------------------------------------------------------------------------
                */

                20 => [
                    'content' => null,

                    'image_alt' =>
                        'Page d’accueil du téléchargeur SaveTikVideo',
                ],

                21 => [
                    'content' =>
                        'Comme le téléchargeur fonctionne directement dans le navigateur, vous pouvez l’utiliser sur ordinateur et sur appareil mobile sans installer d’application.',
                    'image_alt' => null,
                ],

                22 => [
                    'content' =>
                        'Collez l’URL TikTok copiée dans le champ de téléchargement de la page d’accueil.',
                    'image_alt' => null,
                ],

                23 => [
                    'content' =>
                        'Étape 3 : collez le lien',
                    'image_alt' => null,
                ],

                24 => [
                    'content' =>
                        'Sélectionnez l’option de téléchargement.',
                    'image_alt' => null,
                ],

                /*
                |--------------------------------------------------------------------------
                | Image Block 25
                |--------------------------------------------------------------------------
                */

                25 => [
                    'content' => null,

                    'image_alt' =>
                        'Options de téléchargement d’une vidéo TikTok sur SaveTikVideo',
                ],

                26 => [
                    'content' =>
                        'SaveTikVideo traite le lien et récupère les formats de téléchargement disponibles.',
                    'image_alt' => null,
                ],
            ];


            /*
            |--------------------------------------------------------------------------
            | Save Every Block Translation
            |--------------------------------------------------------------------------
            */

            foreach ($blocks as $blockId => $translation) {

                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'fr',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
        });
    }
}