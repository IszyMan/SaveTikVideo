<?php

namespace Database\Seeders;

use App\Models\CategoryTranslation;
use App\Models\PostBlockTranslation;
use App\Models\PostTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Post2TranslationsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Spanish - Category
            |--------------------------------------------------------------------------
            */

            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'es',
                ],
                [
                    'name' => 'Guías de descarga de TikTok',
                    'slug' => 'guias-descarga-tiktok',
                    'description' =>
                        'Aprende a descargar tus videos favoritos de TikTok en línea sin marca de agua con guías sencillas paso a paso. Descubre tutoriales, consejos, soluciones a problemas comunes y los métodos más recientes para guardar videos de TikTok en calidad HD en Android, iPhone, Windows y Mac.',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | Spanish - Post
            |--------------------------------------------------------------------------
            */

            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'es',
                ],
                [
                    'title' =>
                        'Cómo descargar videos de TikTok sin marca de agua (Guía 2026)',

                    'slug' =>
                        'como-descargar-videos-tiktok-sin-marca-de-agua',

                    'excerpt' =>
                        'TikTok se ha convertido en una de las plataformas más populares del mundo para compartir videos cortos. Ya sea un tutorial de cocina, contenido educativo, inspiración para viajes, comedia o técnicas creativas de edición, en ocasiones puedes querer guardar un video para verlo sin conexión o consultarlo más adelante.',

                    'meta_title' =>
                        'Cómo descargar videos de TikTok sin marca de agua (2026)',

                    'meta_description' =>
                        'Descubre cómo descargar gratis videos de TikTok sin marca de agua en 2026 con SaveTikVideo en Android, iPhone, Windows y Mac.',

                    'meta_keywords' =>
                        'descargar videos TikTok, descargar TikTok sin marca de agua, descargar video TikTok, video TikTok sin marca de agua, SaveTikVideo',

                    'featured_image_alt' =>
                        'Guía para descargar videos de TikTok sin marca de agua',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | Spanish - Article Blocks
            |--------------------------------------------------------------------------
            */

            $spanishBlocks = [

                3 => [
                    'content' =>
                        'Una pregunta frecuente entre los usuarios es: <b>¿Cómo puedo descargar videos de TikTok sin marca de agua?</b>',
                    'image_alt' => null,
                ],

                4 => [
                    'content' =>
                        'Esta guía explica todo lo que necesitas saber, incluyendo cómo descargar videos de TikTok disponibles públicamente, qué dispositivos son compatibles, aspectos relacionados con los derechos de uso y cómo obtener la mejor calidad disponible con <a href="https://savetikvideo.com/es/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],

                5 => [
                    'content' =>
                        '¿Qué es una marca de agua de TikTok?',
                    'image_alt' => null,
                ],

                6 => [
                    'content' =>
                        'Una marca de agua de TikTok es una pequeña superposición animada que muestra el logotipo de TikTok y el nombre de usuario del creador en los videos descargados. Cuando guardas un video directamente desde la aplicación TikTok, esta marca de agua se añade automáticamente.',
                    'image_alt' => null,
                ],

                7 => [
                    'content' =>
                        'La marca de agua ayuda a identificar la fuente original del contenido y a dar crédito al creador. Sin embargo, muchos usuarios prefieren guardar videos sin marca de agua para verlos personalmente sin conexión, utilizarlos en presentaciones o investigaciones, con fines educativos o simplemente disfrutar de una experiencia de visualización más limpia.',
                    'image_alt' => null,
                ],

                8 => [
                    'content' =>
                        'Ten en cuenta que eliminar una marca de agua no transfiere la propiedad del contenido. El video sigue perteneciendo a su creador original.',
                    'image_alt' => null,
                ],

                9 => [
                    'content' =>
                        '¿Por qué descargar videos sin marca de agua?',
                    'image_alt' => null,
                ],

                10 => [
                    'content' =>
                        'Existen varias razones legítimas por las que los usuarios buscan descargar videos sin marca de agua.',
                    'image_alt' => null,
                ],

                11 => [
                    'content' =>
                        'Una experiencia de visualización más limpia.<br>
                        Mejor calidad para ver videos personalmente sin conexión.<br>
                        Mayor facilidad para estudiar tutoriales y videos educativos.<br>
                        Una apariencia más profesional al revisar contenido internamente.<br>
                        Almacenamiento práctico para consultarlo más adelante.',
                    'image_alt' => null,
                ],

                12 => [
                    'content' =>
                        'SaveTikVideo te permite descargar rápidamente videos de TikTok disponibles públicamente sin necesidad de instalar software ni crear una cuenta.',
                    'image_alt' => null,
                ],

                13 => [
                    'content' =>
                        'Guía paso a paso',
                    'image_alt' => null,
                ],

                14 => [
                    'content' =>
                        'Descargar un video de TikTok sin marca de agua es sencillo.',
                    'image_alt' => null,
                ],

                15 => [
                    'content' =>
                        'Paso 1: copia el enlace del video de TikTok',
                    'image_alt' => null,
                ],

                16 => [
                    'content' => null,
                    'image_alt' =>
                        'Copiar el enlace de un video de TikTok',
                ],

                17 => [
                    'content' =>
                        'Abre TikTok y busca el video que quieres descargar.<br><br>
                        Pulsa el botón Compartir y selecciona Copiar enlace.',
                    'image_alt' => null,
                ],

                18 => [
                    'content' =>
                        'Paso 2: visita SaveTikVideo',
                    'image_alt' => null,
                ],

                19 => [
                    'content' =>
                        'Abre tu navegador y visita <a href="https://savetikvideo.com/es/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],

                20 => [
                    'content' => null,
                    'image_alt' =>
                        'Página principal del descargador SaveTikVideo',
                ],

                21 => [
                    'content' =>
                        'Como el descargador funciona directamente en el navegador, puedes utilizarlo tanto en computadoras como en dispositivos móviles sin instalar ninguna aplicación.',
                    'image_alt' => null,
                ],

                22 => [
                    'content' =>
                        'Pega la URL de TikTok que copiaste en el campo de descarga de la página principal.',
                    'image_alt' => null,
                ],

                23 => [
                    'content' =>
                        'Paso 3: pega el enlace',
                    'image_alt' => null,
                ],

                24 => [
                    'content' =>
                        'Selecciona la opción de descarga.',
                    'image_alt' => null,
                ],

                25 => [
                    'content' => null,
                    'image_alt' =>
                        'Opciones para descargar un video de TikTok en SaveTikVideo',
                ],

                26 => [
                    'content' =>
                        'SaveTikVideo procesa el enlace y obtiene los formatos de descarga disponibles.',
                    'image_alt' => null,
                ],
            ];


            foreach ($spanishBlocks as $blockId => $translation) {

                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'es',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
            
            
            /*
            |--------------------------------------------------------------------------
            | Portuguese - Category
            |--------------------------------------------------------------------------
            */
            
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'pt',
                ],
                [
                    'name' => 'Guias de download do TikTok',
                    'slug' => 'guias-download-tiktok',
                    'description' =>
                        'Aprenda a baixar seus vídeos favoritos do TikTok online sem marca d’água com guias simples e passo a passo. Encontre tutoriais, dicas, soluções para problemas comuns e os métodos mais recentes para salvar vídeos do TikTok em qualidade HD no Android, iPhone, Windows e Mac.',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Portuguese - Post
            |--------------------------------------------------------------------------
            */
            
            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'pt',
                ],
                [
                    'title' =>
                        'Como baixar vídeos do TikTok sem marca d’água (Guia 2026)',
            
                    'slug' =>
                        'como-baixar-videos-tiktok-sem-marca-dagua',
            
                    'excerpt' =>
                        'O TikTok se tornou uma das plataformas mais populares do mundo para compartilhar vídeos curtos. Seja um tutorial de culinária, conteúdo educativo, inspiração para viagens, comédia ou técnicas criativas de edição, às vezes você pode querer salvar um vídeo para assistir offline ou consultar mais tarde.',
            
                    'meta_title' =>
                        'Como baixar vídeos do TikTok sem marca d’água (2026)',
            
                    'meta_description' =>
                        'Descubra como baixar gratuitamente vídeos do TikTok sem marca d’água em 2026 com o SaveTikVideo no Android, iPhone, Windows e Mac.',
            
                    'meta_keywords' =>
                        'baixar vídeo TikTok, baixar TikTok sem marca d’água, download TikTok, vídeo TikTok sem marca d’água, SaveTikVideo',
            
                    'featured_image_alt' =>
                        'Guia para baixar vídeos do TikTok sem marca d’água',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Portuguese - Article Blocks
            |--------------------------------------------------------------------------
            */
            
            $portugueseBlocks = [
            
                3 => [
                    'content' =>
                        'Uma pergunta comum entre os usuários é: <b>Como posso baixar vídeos do TikTok sem marca d’água?</b>',
                    'image_alt' => null,
                ],
            
                4 => [
                    'content' =>
                        'Este guia explica tudo o que você precisa saber, incluindo como baixar vídeos do TikTok disponíveis publicamente, quais dispositivos são compatíveis, aspectos relacionados aos direitos de uso e como obter a melhor qualidade disponível com o <a href="https://savetikvideo.com/pt/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                5 => [
                    'content' =>
                        'O que é uma marca d’água do TikTok?',
                    'image_alt' => null,
                ],
            
                6 => [
                    'content' =>
                        'A marca d’água do TikTok é uma pequena sobreposição animada que exibe o logotipo do TikTok e o nome de usuário do criador nos vídeos baixados. Quando você salva um vídeo diretamente pelo aplicativo TikTok, essa marca d’água é adicionada automaticamente.',
                    'image_alt' => null,
                ],
            
                7 => [
                    'content' =>
                        'A marca d’água ajuda a identificar a fonte original do conteúdo e a dar crédito ao criador. No entanto, muitos usuários preferem salvar vídeos sem marca d’água para assistir offline para uso pessoal, utilizar em apresentações ou pesquisas, para fins educacionais ou simplesmente para ter uma experiência de visualização mais limpa.',
                    'image_alt' => null,
                ],
            
                8 => [
                    'content' =>
                        'Lembre-se de que remover uma marca d’água não transfere a propriedade do conteúdo. O vídeo continua pertencendo ao criador original.',
                    'image_alt' => null,
                ],
            
                9 => [
                    'content' =>
                        'Por que baixar vídeos sem marca d’água?',
                    'image_alt' => null,
                ],
            
                10 => [
                    'content' =>
                        'Existem vários motivos legítimos pelos quais os usuários procuram downloads sem marca d’água.',
                    'image_alt' => null,
                ],
            
                11 => [
                    'content' =>
                        'Uma experiência de visualização mais limpa.<br>
                        Melhor qualidade para assistir offline para uso pessoal.<br>
                        Mais facilidade para estudar tutoriais e vídeos educativos.<br>
                        Uma aparência mais profissional ao analisar conteúdo internamente.<br>
                        Armazenamento prático para consultar posteriormente.',
                    'image_alt' => null,
                ],
            
                12 => [
                    'content' =>
                        'O SaveTikVideo permite baixar rapidamente vídeos do TikTok disponíveis publicamente sem precisar instalar software ou criar uma conta.',
                    'image_alt' => null,
                ],
            
                13 => [
                    'content' =>
                        'Guia passo a passo',
                    'image_alt' => null,
                ],
            
                14 => [
                    'content' =>
                        'Baixar um vídeo do TikTok sem marca d’água é simples.',
                    'image_alt' => null,
                ],
            
                15 => [
                    'content' =>
                        'Passo 1: copie o link do vídeo do TikTok',
                    'image_alt' => null,
                ],
            
                16 => [
                    'content' => null,
                    'image_alt' =>
                        'Copiar o link de um vídeo do TikTok',
                ],
            
                17 => [
                    'content' =>
                        'Abra o TikTok e encontre o vídeo que deseja baixar.<br><br>
                        Toque no botão Compartilhar e selecione Copiar link.',
                    'image_alt' => null,
                ],
            
                18 => [
                    'content' =>
                        'Passo 2: acesse o SaveTikVideo',
                    'image_alt' => null,
                ],
            
                19 => [
                    'content' =>
                        'Abra seu navegador e acesse o <a href="https://savetikvideo.com/pt/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                20 => [
                    'content' => null,
                    'image_alt' =>
                        'Página inicial do downloader SaveTikVideo',
                ],
            
                21 => [
                    'content' =>
                        'Como o downloader funciona diretamente no navegador, você pode usá-lo em computadores e dispositivos móveis sem instalar nenhum aplicativo.',
                    'image_alt' => null,
                ],
            
                22 => [
                    'content' =>
                        'Cole a URL do TikTok que você copiou no campo de download da página inicial.',
                    'image_alt' => null,
                ],
            
                23 => [
                    'content' =>
                        'Passo 3: cole o link',
                    'image_alt' => null,
                ],
            
                24 => [
                    'content' =>
                        'Selecione a opção de download.',
                    'image_alt' => null,
                ],
            
                25 => [
                    'content' => null,
                    'image_alt' =>
                        'Opções para baixar um vídeo do TikTok no SaveTikVideo',
                ],
            
                26 => [
                    'content' =>
                        'O SaveTikVideo processa o link e recupera os formatos de download disponíveis.',
                    'image_alt' => null,
                ],
            ];
            
            
            foreach ($portugueseBlocks as $blockId => $translation) {
            
                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'pt',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
            
            
            /*
            |--------------------------------------------------------------------------
            | Indonesian - Category
            |--------------------------------------------------------------------------
            */
            
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'id',
                ],
                [
                    'name' => 'Panduan Download TikTok',
                    'slug' => 'panduan-download-tiktok',
                    'description' =>
                        'Pelajari cara mengunduh video TikTok favorit Anda secara online tanpa watermark melalui panduan langkah demi langkah yang mudah diikuti. Temukan tutorial, tips, solusi untuk masalah umum, dan metode terbaru untuk menyimpan video TikTok dalam kualitas HD di Android, iPhone, Windows, dan Mac.',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Indonesian - Post
            |--------------------------------------------------------------------------
            */
            
            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'id',
                ],
                [
                    'title' =>
                        'Cara Download Video TikTok Tanpa Watermark (Panduan 2026)',
            
                    'slug' =>
                        'cara-download-video-tiktok-tanpa-watermark',
            
                    'excerpt' =>
                        'TikTok telah menjadi salah satu platform paling populer di dunia untuk berbagi video pendek. Baik itu tutorial memasak, konten edukasi, inspirasi perjalanan, komedi, maupun teknik editing kreatif, terkadang Anda mungkin ingin menyimpan video untuk ditonton secara offline atau dilihat kembali nanti.',
            
                    'meta_title' =>
                        'Cara Download Video TikTok Tanpa Watermark (2026)',
            
                    'meta_description' =>
                        'Pelajari cara download video TikTok tanpa watermark secara gratis pada 2026 dengan SaveTikVideo di Android, iPhone, Windows, dan Mac.',
            
                    'meta_keywords' =>
                        'download video TikTok, download TikTok tanpa watermark, unduh video TikTok, video TikTok tanpa watermark, SaveTikVideo',
            
                    'featured_image_alt' =>
                        'Panduan download video TikTok tanpa watermark',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Indonesian - Article Blocks
            |--------------------------------------------------------------------------
            */
            
            $indonesianBlocks = [
            
                3 => [
                    'content' =>
                        'Salah satu pertanyaan yang sering diajukan pengguna adalah: <b>Bagaimana cara download video TikTok tanpa watermark?</b>',
                    'image_alt' => null,
                ],
            
                4 => [
                    'content' =>
                        'Panduan ini menjelaskan semua yang perlu Anda ketahui, termasuk cara mengunduh video TikTok yang tersedia untuk publik, perangkat apa saja yang didukung, hal-hal terkait hak penggunaan, dan cara mendapatkan kualitas terbaik yang tersedia menggunakan <a href="https://savetikvideo.com/id/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                5 => [
                    'content' =>
                        'Apa itu watermark TikTok?',
                    'image_alt' => null,
                ],
            
                6 => [
                    'content' =>
                        'Watermark TikTok adalah tanda kecil bergerak yang menampilkan logo TikTok dan nama pengguna kreator pada video yang diunduh. Ketika Anda menyimpan video langsung melalui aplikasi TikTok, watermark ini akan ditambahkan secara otomatis.',
                    'image_alt' => null,
                ],
            
                7 => [
                    'content' =>
                        'Watermark membantu mengidentifikasi sumber asli konten dan memberikan kredit kepada kreator. Namun, banyak pengguna memilih menyimpan video tanpa watermark untuk ditonton secara offline untuk penggunaan pribadi, digunakan dalam presentasi atau penelitian, untuk keperluan pendidikan, atau sekadar menikmati tampilan video yang lebih bersih.',
                    'image_alt' => null,
                ],
            
                8 => [
                    'content' =>
                        'Perlu diingat bahwa menghapus watermark tidak memindahkan kepemilikan konten. Video tersebut tetap menjadi milik kreator aslinya.',
                    'image_alt' => null,
                ],
            
                9 => [
                    'content' =>
                        'Mengapa download video tanpa watermark?',
                    'image_alt' => null,
                ],
            
                10 => [
                    'content' =>
                        'Ada beberapa alasan yang sah mengapa pengguna mencari cara untuk mengunduh video tanpa watermark.',
                    'image_alt' => null,
                ],
            
                11 => [
                    'content' =>
                        'Pengalaman menonton yang lebih bersih.<br>
                        Kualitas yang lebih baik untuk menonton secara offline untuk penggunaan pribadi.<br>
                        Lebih mudah mempelajari tutorial dan video edukasi.<br>
                        Tampilan yang lebih profesional saat meninjau konten secara internal.<br>
                        Penyimpanan yang praktis untuk dilihat kembali di kemudian hari.',
                    'image_alt' => null,
                ],
            
                12 => [
                    'content' =>
                        'SaveTikVideo memungkinkan Anda mengunduh video TikTok yang tersedia untuk publik dengan cepat tanpa perlu menginstal perangkat lunak atau membuat akun.',
                    'image_alt' => null,
                ],
            
                13 => [
                    'content' =>
                        'Panduan langkah demi langkah',
                    'image_alt' => null,
                ],
            
                14 => [
                    'content' =>
                        'Mengunduh video TikTok tanpa watermark sangat mudah.',
                    'image_alt' => null,
                ],
            
                15 => [
                    'content' =>
                        'Langkah 1: salin link video TikTok',
                    'image_alt' => null,
                ],
            
                16 => [
                    'content' => null,
                    'image_alt' =>
                        'Menyalin link video TikTok',
                ],
            
                17 => [
                    'content' =>
                        'Buka TikTok dan temukan video yang ingin Anda unduh.<br><br>
                        Ketuk tombol Bagikan, lalu pilih Salin tautan.',
                    'image_alt' => null,
                ],
            
                18 => [
                    'content' =>
                        'Langkah 2: buka SaveTikVideo',
                    'image_alt' => null,
                ],
            
                19 => [
                    'content' =>
                        'Buka browser Anda dan kunjungi <a href="https://savetikvideo.com/id/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                20 => [
                    'content' => null,
                    'image_alt' =>
                        'Halaman utama downloader SaveTikVideo',
                ],
            
                21 => [
                    'content' =>
                        'Karena downloader ini bekerja langsung di browser, Anda dapat menggunakannya di komputer maupun perangkat seluler tanpa perlu menginstal aplikasi apa pun.',
                    'image_alt' => null,
                ],
            
                22 => [
                    'content' =>
                        'Tempel URL TikTok yang telah Anda salin ke kolom download di halaman utama.',
                    'image_alt' => null,
                ],
            
                23 => [
                    'content' =>
                        'Langkah 3: tempel link',
                    'image_alt' => null,
                ],
            
                24 => [
                    'content' =>
                        'Pilih opsi download.',
                    'image_alt' => null,
                ],
            
                25 => [
                    'content' => null,
                    'image_alt' =>
                        'Opsi download video TikTok di SaveTikVideo',
                ],
            
                26 => [
                    'content' =>
                        'SaveTikVideo memproses link dan mengambil format download yang tersedia.',
                    'image_alt' => null,
                ],
            ];
            
            
            foreach ($indonesianBlocks as $blockId => $translation) {
            
                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'id',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
            
            
            
            /*
            |--------------------------------------------------------------------------
            | German - Category
            |--------------------------------------------------------------------------
            */
            
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'de',
                ],
                [
                    'name' => 'TikTok-Download-Anleitungen',
                    'slug' => 'tiktok-download-anleitungen',
                    'description' =>
                        'Erfahre mit einfachen Schritt-für-Schritt-Anleitungen, wie du deine Lieblingsvideos von TikTok online ohne Wasserzeichen herunterladen kannst. Entdecke Tutorials, Tipps, Lösungen für häufige Probleme und aktuelle Methoden zum Speichern von TikTok-Videos in HD-Qualität auf Android, iPhone, Windows und Mac.',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | German - Post
            |--------------------------------------------------------------------------
            */
            
            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'de',
                ],
                [
                    'title' =>
                        'TikTok-Videos ohne Wasserzeichen herunterladen (Anleitung 2026)',
            
                    'slug' =>
                        'tiktok-videos-ohne-wasserzeichen-herunterladen',
            
                    'excerpt' =>
                        'TikTok ist zu einer der beliebtesten Plattformen der Welt für kurze Videos geworden. Ob Koch-Tutorial, Lerninhalt, Reiseinspiration, Comedy oder kreative Bearbeitungstechniken – manchmal möchtest du ein Video speichern, um es offline anzusehen oder später erneut aufzurufen.',
            
                    'meta_title' =>
                        'TikTok-Videos ohne Wasserzeichen herunterladen (2026)',
            
                    'meta_description' =>
                        'Erfahre, wie du 2026 mit SaveTikVideo kostenlos TikTok-Videos ohne Wasserzeichen auf Android, iPhone, Windows und Mac herunterladen kannst.',
            
                    'meta_keywords' =>
                        'TikTok Video herunterladen, TikTok ohne Wasserzeichen herunterladen, TikTok Download, TikTok Video ohne Wasserzeichen, SaveTikVideo',
            
                    'featured_image_alt' =>
                        'Anleitung zum Herunterladen von TikTok-Videos ohne Wasserzeichen',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | German - Article Blocks
            |--------------------------------------------------------------------------
            */
            
            $germanBlocks = [
            
                3 => [
                    'content' =>
                        'Eine häufig gestellte Frage lautet: <b>Wie kann ich TikTok-Videos ohne Wasserzeichen herunterladen?</b>',
                    'image_alt' => null,
                ],
            
                4 => [
                    'content' =>
                        'In dieser Anleitung erfährst du alles Wichtige: wie du öffentlich verfügbare TikTok-Videos herunterladen kannst, welche Geräte unterstützt werden, was bei den Nutzungsrechten zu beachten ist und wie du mit <a href="https://savetikvideo.com/de/">SaveTikVideo</a> die bestmögliche verfügbare Qualität erhältst.',
                    'image_alt' => null,
                ],
            
                5 => [
                    'content' =>
                        'Was ist ein TikTok-Wasserzeichen?',
                    'image_alt' => null,
                ],
            
                6 => [
                    'content' =>
                        'Ein TikTok-Wasserzeichen ist eine kleine animierte Einblendung, die das TikTok-Logo und den Benutzernamen des Erstellers auf heruntergeladenen Videos anzeigt. Wenn du ein Video direkt über die TikTok-App speicherst, wird dieses Wasserzeichen automatisch hinzugefügt.',
                    'image_alt' => null,
                ],
            
                7 => [
                    'content' =>
                        'Das Wasserzeichen hilft dabei, die ursprüngliche Quelle des Inhalts zu erkennen und den Ersteller zu nennen. Viele Nutzer bevorzugen jedoch Videos ohne Wasserzeichen, um sie privat offline anzusehen, für Präsentationen oder Recherchen zu verwenden, zu Bildungszwecken zu nutzen oder einfach ein übersichtlicheres Seherlebnis zu genießen.',
                    'image_alt' => null,
                ],
            
                8 => [
                    'content' =>
                        'Beachte, dass das Entfernen eines Wasserzeichens die Eigentumsrechte am Inhalt nicht überträgt. Das Video gehört weiterhin dem ursprünglichen Ersteller.',
                    'image_alt' => null,
                ],
            
                9 => [
                    'content' =>
                        'Warum Videos ohne Wasserzeichen herunterladen?',
                    'image_alt' => null,
                ],
            
                10 => [
                    'content' =>
                        'Es gibt mehrere legitime Gründe, warum Nutzer Videos ohne Wasserzeichen herunterladen möchten.',
                    'image_alt' => null,
                ],
            
                11 => [
                    'content' =>
                        'Ein übersichtlicheres Seherlebnis.<br>
                        Bessere Qualität für die private Offline-Wiedergabe.<br>
                        Tutorials und Lernvideos lassen sich leichter ansehen und analysieren.<br>
                        Ein professionelleres Erscheinungsbild bei der internen Betrachtung von Inhalten.<br>
                        Praktische Speicherung für die spätere Verwendung.',
                    'image_alt' => null,
                ],
            
                12 => [
                    'content' =>
                        'Mit SaveTikVideo kannst du öffentlich verfügbare TikTok-Videos schnell herunterladen, ohne Software installieren oder ein Konto erstellen zu müssen.',
                    'image_alt' => null,
                ],
            
                13 => [
                    'content' =>
                        'Schritt-für-Schritt-Anleitung',
                    'image_alt' => null,
                ],
            
                14 => [
                    'content' =>
                        'Ein TikTok-Video ohne Wasserzeichen herunterzuladen ist ganz einfach.',
                    'image_alt' => null,
                ],
            
                15 => [
                    'content' =>
                        'Schritt 1: Link des TikTok-Videos kopieren',
                    'image_alt' => null,
                ],
            
                16 => [
                    'content' => null,
                    'image_alt' =>
                        'Link eines TikTok-Videos kopieren',
                ],
            
                17 => [
                    'content' =>
                        'Öffne TikTok und suche das Video, das du herunterladen möchtest.<br><br>
                        Tippe auf die Schaltfläche Teilen und wähle Link kopieren.',
                    'image_alt' => null,
                ],
            
                18 => [
                    'content' =>
                        'Schritt 2: SaveTikVideo öffnen',
                    'image_alt' => null,
                ],
            
                19 => [
                    'content' =>
                        'Öffne deinen Browser und rufe <a href="https://savetikvideo.com/de/">SaveTikVideo</a> auf.',
                    'image_alt' => null,
                ],
            
                20 => [
                    'content' => null,
                    'image_alt' =>
                        'Startseite des SaveTikVideo-Downloaders',
                ],
            
                21 => [
                    'content' =>
                        'Da der Downloader direkt im Browser funktioniert, kannst du ihn auf Computern und Mobilgeräten verwenden, ohne eine Anwendung installieren zu müssen.',
                    'image_alt' => null,
                ],
            
                22 => [
                    'content' =>
                        'Füge die kopierte TikTok-URL in das Download-Feld auf der Startseite ein.',
                    'image_alt' => null,
                ],
            
                23 => [
                    'content' =>
                        'Schritt 3: Link einfügen',
                    'image_alt' => null,
                ],
            
                24 => [
                    'content' =>
                        'Wähle die gewünschte Download-Option aus.',
                    'image_alt' => null,
                ],
            
                25 => [
                    'content' => null,
                    'image_alt' =>
                        'Download-Optionen für ein TikTok-Video auf SaveTikVideo',
                ],
            
                26 => [
                    'content' =>
                        'SaveTikVideo verarbeitet den Link und ruft die verfügbaren Download-Formate ab.',
                    'image_alt' => null,
                ],
            ];
            
            
            foreach ($germanBlocks as $blockId => $translation) {
            
                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'de',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
            
            
            
            /*
            |--------------------------------------------------------------------------
            | Vietnamese - Category
            |--------------------------------------------------------------------------
            */
            
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'vi',
                ],
                [
                    'name' => 'Hướng dẫn tải video TikTok',
                    'slug' => 'huong-dan-tai-video-tiktok',
                    'description' =>
                        'Tìm hiểu cách tải các video TikTok yêu thích trực tuyến không có watermark với hướng dẫn từng bước đơn giản. Khám phá các bài hướng dẫn, mẹo, cách khắc phục những vấn đề thường gặp và các phương pháp mới nhất để lưu video TikTok chất lượng HD trên Android, iPhone, Windows và Mac.',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Vietnamese - Post
            |--------------------------------------------------------------------------
            */
            
            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'vi',
                ],
                [
                    'title' =>
                        'Cách tải video TikTok không có watermark (Hướng dẫn 2026)',
            
                    'slug' =>
                        'cach-tai-video-tiktok-khong-watermark',
            
                    'excerpt' =>
                        'TikTok đã trở thành một trong những nền tảng chia sẻ video ngắn phổ biến nhất thế giới. Cho dù đó là video hướng dẫn nấu ăn, nội dung giáo dục, cảm hứng du lịch, hài hước hay các kỹ thuật chỉnh sửa sáng tạo, đôi khi bạn có thể muốn lưu video để xem ngoại tuyến hoặc xem lại sau.',
            
                    'meta_title' =>
                        'Cách tải video TikTok không có watermark (2026)',
            
                    'meta_description' =>
                        'Tìm hiểu cách tải video TikTok không có watermark miễn phí trong năm 2026 bằng SaveTikVideo trên Android, iPhone, Windows và Mac.',
            
                    'meta_keywords' =>
                        'tải video TikTok, tải TikTok không watermark, download video TikTok, video TikTok không watermark, SaveTikVideo',
            
                    'featured_image_alt' =>
                        'Hướng dẫn tải video TikTok không có watermark',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Vietnamese - Article Blocks
            |--------------------------------------------------------------------------
            */
            
            $vietnameseBlocks = [
            
                3 => [
                    'content' =>
                        'Một câu hỏi phổ biến của người dùng là: <b>Làm thế nào để tải video TikTok không có watermark?</b>',
                    'image_alt' => null,
                ],
            
                4 => [
                    'content' =>
                        'Hướng dẫn này giải thích mọi điều bạn cần biết, bao gồm cách tải các video TikTok được công khai, những thiết bị được hỗ trợ, các vấn đề liên quan đến quyền sử dụng nội dung và cách tải video với chất lượng tốt nhất hiện có bằng <a href="https://savetikvideo.com/vi/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                5 => [
                    'content' =>
                        'Watermark TikTok là gì?',
                    'image_alt' => null,
                ],
            
                6 => [
                    'content' =>
                        'Watermark TikTok là một lớp phủ nhỏ có chuyển động, hiển thị logo TikTok và tên người dùng của nhà sáng tạo trên video đã tải xuống. Khi bạn lưu video trực tiếp từ ứng dụng TikTok, watermark này sẽ tự động được thêm vào.',
                    'image_alt' => null,
                ],
            
                7 => [
                    'content' =>
                        'Watermark giúp xác định nguồn gốc của nội dung và ghi nhận nhà sáng tạo. Tuy nhiên, nhiều người dùng muốn lưu video không có watermark để xem ngoại tuyến cho mục đích cá nhân, sử dụng trong bài thuyết trình hoặc nghiên cứu, phục vụ mục đích giáo dục hoặc đơn giản là có trải nghiệm xem gọn gàng hơn.',
                    'image_alt' => null,
                ],
            
                8 => [
                    'content' =>
                        'Lưu ý rằng việc xóa watermark không làm thay đổi quyền sở hữu nội dung. Video vẫn thuộc về nhà sáng tạo ban đầu.',
                    'image_alt' => null,
                ],
            
                9 => [
                    'content' =>
                        'Tại sao nên tải video không có watermark?',
                    'image_alt' => null,
                ],
            
                10 => [
                    'content' =>
                        'Có nhiều lý do chính đáng khiến người dùng muốn tải video không có watermark.',
                    'image_alt' => null,
                ],
            
                11 => [
                    'content' =>
                        'Trải nghiệm xem gọn gàng hơn.<br>
                        Chất lượng tốt hơn khi xem ngoại tuyến cho mục đích cá nhân.<br>
                        Dễ dàng nghiên cứu các video hướng dẫn và nội dung giáo dục.<br>
                        Giao diện chuyên nghiệp hơn khi xem xét nội dung nội bộ.<br>
                        Lưu trữ thuận tiện để xem lại sau.',
                    'image_alt' => null,
                ],
            
                12 => [
                    'content' =>
                        'SaveTikVideo cho phép bạn nhanh chóng tải các video TikTok được công khai mà không cần cài đặt phần mềm hoặc tạo tài khoản.',
                    'image_alt' => null,
                ],
            
                13 => [
                    'content' =>
                        'Hướng dẫn từng bước',
                    'image_alt' => null,
                ],
            
                14 => [
                    'content' =>
                        'Tải video TikTok không có watermark rất đơn giản.',
                    'image_alt' => null,
                ],
            
                15 => [
                    'content' =>
                        'Bước 1: Sao chép liên kết video TikTok',
                    'image_alt' => null,
                ],
            
                16 => [
                    'content' => null,
                    'image_alt' =>
                        'Sao chép liên kết của video TikTok',
                ],
            
                17 => [
                    'content' =>
                        'Mở TikTok và tìm video bạn muốn tải xuống.<br><br>
                        Nhấn vào nút Chia sẻ rồi chọn Sao chép liên kết.',
                    'image_alt' => null,
                ],
            
                18 => [
                    'content' =>
                        'Bước 2: Truy cập SaveTikVideo',
                    'image_alt' => null,
                ],
            
                19 => [
                    'content' =>
                        'Mở trình duyệt của bạn và truy cập <a href="https://savetikvideo.com/vi/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                20 => [
                    'content' => null,
                    'image_alt' =>
                        'Trang chủ của công cụ tải video SaveTikVideo',
                ],
            
                21 => [
                    'content' =>
                        'Vì công cụ tải video hoạt động trực tiếp trong trình duyệt, bạn có thể sử dụng trên cả máy tính và thiết bị di động mà không cần cài đặt bất kỳ ứng dụng nào.',
                    'image_alt' => null,
                ],
            
                22 => [
                    'content' =>
                        'Dán URL TikTok mà bạn đã sao chép vào ô tải xuống trên trang chủ.',
                    'image_alt' => null,
                ],
            
                23 => [
                    'content' =>
                        'Bước 3: Dán liên kết',
                    'image_alt' => null,
                ],
            
                24 => [
                    'content' =>
                        'Chọn tùy chọn tải xuống.',
                    'image_alt' => null,
                ],
            
                25 => [
                    'content' => null,
                    'image_alt' =>
                        'Các tùy chọn tải video TikTok trên SaveTikVideo',
                ],
            
                26 => [
                    'content' =>
                        'SaveTikVideo xử lý liên kết và lấy các định dạng tải xuống hiện có.',
                    'image_alt' => null,
                ],
            ];
            
            
            foreach ($vietnameseBlocks as $blockId => $translation) {
            
                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'vi',
                    ],
                    [
                        'content' => $translation['content'],
                        'image_alt' => $translation['image_alt'],
                    ]
                );
            }
            
            
            
            /*
            |--------------------------------------------------------------------------
            | Arabic - Category
            |--------------------------------------------------------------------------
            */
            
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => 2,
                    'locale' => 'ar',
                ],
                [
                    'name' => 'أدلة تحميل فيديوهات TikTok',
                    'slug' => 'أدلة-تحميل-فيديوهات-tiktok',
                    'description' =>
                        'تعرّف على كيفية تحميل فيديوهات TikTok المفضلة لديك عبر الإنترنت بدون علامة مائية من خلال أدلة سهلة خطوة بخطوة. اكتشف الشروحات والنصائح وحلول المشكلات الشائعة وأحدث الطرق لحفظ فيديوهات TikTok بجودة HD على Android وiPhone وWindows وMac.',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Arabic - Post
            |--------------------------------------------------------------------------
            */
            
            PostTranslation::updateOrCreate(
                [
                    'post_id' => 2,
                    'locale' => 'ar',
                ],
                [
                    'title' =>
                        'كيفية تحميل فيديوهات TikTok بدون علامة مائية (دليل 2026)',
            
                    'slug' =>
                        'تحميل-فيديوهات-tiktok-بدون-علامة-مائية',
            
                    'excerpt' =>
                        'أصبح TikTok واحدًا من أشهر المنصات في العالم لمشاركة مقاطع الفيديو القصيرة. سواء كان الفيديو شرحًا للطهي أو محتوى تعليميًا أو مصدر إلهام للسفر أو مقطعًا كوميديًا أو يتناول تقنيات إبداعية لتحرير الفيديو، فقد ترغب أحيانًا في حفظه لمشاهدته بدون اتصال بالإنترنت أو الرجوع إليه لاحقًا.',
            
                    'meta_title' =>
                        'كيفية تحميل فيديوهات TikTok بدون علامة مائية (2026)',
            
                    'meta_description' =>
                        'تعرّف على كيفية تحميل فيديوهات TikTok بدون علامة مائية مجانًا في 2026 باستخدام SaveTikVideo على Android وiPhone وWindows وMac.',
            
                    'meta_keywords' =>
                        'تحميل فيديو TikTok, تحميل TikTok بدون علامة مائية, تنزيل فيديو TikTok, فيديو TikTok بدون علامة مائية, SaveTikVideo',
            
                    'featured_image_alt' =>
                        'دليل تحميل فيديوهات TikTok بدون علامة مائية',
                ]
            );
            
            
            /*
            |--------------------------------------------------------------------------
            | Arabic - Article Blocks
            |--------------------------------------------------------------------------
            */
            
            $arabicBlocks = [
            
                3 => [
                    'content' =>
                        'أحد الأسئلة الشائعة بين المستخدمين هو: <b>كيف يمكنني تحميل فيديوهات TikTok بدون علامة مائية؟</b>',
                    'image_alt' => null,
                ],
            
                4 => [
                    'content' =>
                        'يشرح هذا الدليل كل ما تحتاج إلى معرفته، بما في ذلك كيفية تحميل فيديوهات TikTok المتاحة للعامة، والأجهزة المدعومة، والجوانب المتعلقة بحقوق استخدام المحتوى، وكيفية الحصول على أفضل جودة متاحة باستخدام <a href="https://savetikvideo.com/ar/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                5 => [
                    'content' =>
                        'ما هي العلامة المائية في TikTok؟',
                    'image_alt' => null,
                ],
            
                6 => [
                    'content' =>
                        'العلامة المائية في TikTok هي علامة متحركة صغيرة تظهر على الفيديوهات التي يتم تنزيلها، وتتضمن شعار TikTok واسم مستخدم منشئ المحتوى. عند حفظ فيديو مباشرة من تطبيق TikTok، تتم إضافة هذه العلامة المائية تلقائيًا.',
                    'image_alt' => null,
                ],
            
                7 => [
                    'content' =>
                        'تساعد العلامة المائية على تحديد المصدر الأصلي للمحتوى ونسبه إلى منشئه. ومع ذلك، يفضّل العديد من المستخدمين حفظ الفيديوهات بدون علامة مائية لمشاهدتها شخصيًا بدون اتصال بالإنترنت، أو استخدامها في العروض التقديمية أو الأبحاث، أو لأغراض تعليمية، أو ببساطة للحصول على تجربة مشاهدة أكثر وضوحًا.',
                    'image_alt' => null,
                ],
            
                8 => [
                    'content' =>
                        'ضع في اعتبارك أن إزالة العلامة المائية لا تنقل ملكية المحتوى. يظل الفيديو ملكًا لمنشئ المحتوى الأصلي.',
                    'image_alt' => null,
                ],
            
                9 => [
                    'content' =>
                        'لماذا يتم تحميل الفيديوهات بدون علامة مائية؟',
                    'image_alt' => null,
                ],
            
                10 => [
                    'content' =>
                        'هناك عدة أسباب مشروعة تجعل المستخدمين يرغبون في تحميل الفيديوهات بدون علامة مائية.',
                    'image_alt' => null,
                ],
            
                11 => [
                    'content' =>
                        'تجربة مشاهدة أكثر وضوحًا.<br>
                        جودة أفضل للمشاهدة الشخصية بدون اتصال بالإنترنت.<br>
                        سهولة أكبر في دراسة الشروحات والفيديوهات التعليمية.<br>
                        مظهر أكثر احترافية عند مراجعة المحتوى داخليًا.<br>
                        حفظ الفيديوهات بسهولة للرجوع إليها لاحقًا.',
                    'image_alt' => null,
                ],
            
                12 => [
                    'content' =>
                        'يتيح لك SaveTikVideo تحميل فيديوهات TikTok المتاحة للعامة بسرعة دون الحاجة إلى تثبيت أي برنامج أو إنشاء حساب.',
                    'image_alt' => null,
                ],
            
                13 => [
                    'content' =>
                        'دليل خطوة بخطوة',
                    'image_alt' => null,
                ],
            
                14 => [
                    'content' =>
                        'تحميل فيديو من TikTok بدون علامة مائية أمر بسيط.',
                    'image_alt' => null,
                ],
            
                15 => [
                    'content' =>
                        'الخطوة 1: انسخ رابط فيديو TikTok',
                    'image_alt' => null,
                ],
            
                16 => [
                    'content' => null,
                    'image_alt' =>
                        'نسخ رابط فيديو TikTok',
                ],
            
                17 => [
                    'content' =>
                        'افتح TikTok وابحث عن الفيديو الذي تريد تحميله.<br><br>
                        اضغط على زر المشاركة ثم اختر نسخ الرابط.',
                    'image_alt' => null,
                ],
            
                18 => [
                    'content' =>
                        'الخطوة 2: افتح SaveTikVideo',
                    'image_alt' => null,
                ],
            
                19 => [
                    'content' =>
                        'افتح متصفحك وانتقل إلى <a href="https://savetikvideo.com/ar/">SaveTikVideo.</a>',
                    'image_alt' => null,
                ],
            
                20 => [
                    'content' => null,
                    'image_alt' =>
                        'الصفحة الرئيسية لأداة تحميل SaveTikVideo',
                ],
            
                21 => [
                    'content' =>
                        'نظرًا لأن أداة التحميل تعمل مباشرة داخل المتصفح، يمكنك استخدامها على أجهزة الكمبيوتر والهواتف المحمولة دون الحاجة إلى تثبيت أي تطبيق.',
                    'image_alt' => null,
                ],
            
                22 => [
                    'content' =>
                        'الصق رابط TikTok الذي نسخته في حقل التحميل الموجود في الصفحة الرئيسية.',
                    'image_alt' => null,
                ],
            
                23 => [
                    'content' =>
                        'الخطوة 3: الصق الرابط',
                    'image_alt' => null,
                ],
            
                24 => [
                    'content' =>
                        'اختر خيار التحميل.',
                    'image_alt' => null,
                ],
            
                25 => [
                    'content' => null,
                    'image_alt' =>
                        'خيارات تحميل فيديو TikTok على SaveTikVideo',
                ],
            
                26 => [
                    'content' =>
                        'يقوم SaveTikVideo بمعالجة الرابط وجلب صيغ التحميل المتاحة.',
                    'image_alt' => null,
                ],
            ];
            
            
            foreach ($arabicBlocks as $blockId => $translation) {
            
                PostBlockTranslation::updateOrCreate(
                    [
                        'post_block_id' => $blockId,
                        'locale' => 'ar',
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