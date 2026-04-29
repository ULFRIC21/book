<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\ChapterComment;
use App\Models\Genre;
use App\Models\Plan;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoBookClubSeeder extends Seeder
{
    public function run()
    {
        $reader = User::updateOrCreate(
            ['email' => 'reader@bookclub.test'],
            [
                'name' => 'Анна Читатель',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $moderator = User::updateOrCreate(
            ['email' => 'moderator@bookclub.test'],
            [
                'name' => 'Илья Модератор',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $plans = [
            [
                'slug' => 'club-friend',
                'name' => 'Друг клуба',
                'price_cents' => 390,
                'currency' => 'RUB',
                'description' => 'Поддержка проекта и ранний доступ к обсуждениям месяца.',
            ],
            [
                'slug' => 'chapter-circle',
                'name' => 'Круг глав',
                'price_cents' => 790,
                'currency' => 'RUB',
                'description' => 'Закрытые обсуждения, подборки и бонусные встречи.',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        $genres = collect([
            ['name' => 'Современная проза', 'slug' => 'modern-prose'],
            ['name' => 'Фантастика', 'slug' => 'science-fiction'],
            ['name' => 'Антиутопия', 'slug' => 'dystopia'],
            ['name' => 'Магический реализм', 'slug' => 'magical-realism'],
            ['name' => 'Эссеистика', 'slug' => 'essays'],
        ])->mapWithKeys(function ($genre) {
            $model = Genre::updateOrCreate(['slug' => $genre['slug']], $genre);

            return [$genre['slug'] => $model];
        });

        foreach ([
            ['name' => 'Классика', 'slug' => 'classics'],
            ['name' => 'Детектив', 'slug' => 'detective'],
            ['name' => 'Фэнтези', 'slug' => 'fantasy'],
            ['name' => 'Исторический роман', 'slug' => 'historical-novel'],
            ['name' => 'Психология', 'slug' => 'psychology'],
            ['name' => 'Научпоп', 'slug' => 'popular-science'],
            ['name' => 'Бизнес', 'slug' => 'business'],
            ['name' => 'Биография', 'slug' => 'biography'],
        ] as $genreRow) {
            $genres[$genreRow['slug']] = Genre::updateOrCreate(['slug' => $genreRow['slug']], $genreRow);
        }

        $authors = collect([
            [
                'name' => 'Джордж Оруэлл',
                'slug' => 'george-orwell',
                'bio' => 'Британский писатель и эссеист. Его романы о власти, языке и контроле давно стали основой для клубных дискуссий.',
            ],
            [
                'name' => 'Фрэнк Герберт',
                'slug' => 'frank-herbert',
                'bio' => 'Американский фантаст, который умеет говорить о политике, вере и экологии через большую приключенческую прозу.',
            ],
            [
                'name' => 'Габриэль Гарсиа Маркес',
                'slug' => 'gabriel-garcia-marquez',
                'bio' => 'Колумбийский писатель, мастер семейных саг и магического реализма.',
            ],
            [
                'name' => 'Ольга Токарчук',
                'slug' => 'olga-tokarczuk',
                'bio' => 'Писательница и эссеистка, исследующая память, перемещение и границы человеческого опыта.',
            ],
        ])->mapWithKeys(function ($author) {
            $model = Author::updateOrCreate(['slug' => $author['slug']], $author);

            return [$author['slug'] => $model];
        });

        foreach ([
            [
                'name' => 'Михаил Булгаков',
                'slug' => 'mikhail-bulgakov',
                'bio' => 'Советский писатель, драматург, автор сатирической и философской прозы.',
            ],
            [
                'name' => 'Дж. Р. Р. Толкин',
                'slug' => 'jrr-tolkien',
                'bio' => 'Писатель, филолог, создатель мифологии Средиземья.',
            ],
            [
                'name' => 'Александр Дюма',
                'slug' => 'alexandre-dumas',
                'bio' => 'Французский писатель, мастер приключенческого романа.',
            ],
            [
                'name' => 'Джордж Мартин',
                'slug' => 'george-rr-martin',
                'bio' => 'Современный писатель-фантаст, создатель цикла «Песнь льда и пламени».',
            ],
            [
                'name' => 'Евгения Гинзбург',
                'slug' => 'evgeniya-ginzburg',
                'bio' => 'Советская писательница, мемуаристка.',
            ],
            [
                'name' => 'Стивен Кинг',
                'slug' => 'stephen-king',
                'bio' => 'Американский писатель, мастер психологического и мистического романа.',
            ],
            [
                'name' => 'Артур Конан Дойл',
                'slug' => 'arthur-conan-doyle',
                'bio' => 'Британский писатель, создатель Шерлока Холмса.',
            ],
            [
                'name' => 'Маргарет Митчелл',
                'slug' => 'margaret-mitchell',
                'bio' => 'Американская писательница, автор «Унесённых ветром».',
            ],
            [
                'name' => 'Кэтрин Стокетт',
                'slug' => 'kathryn-stockett',
                'bio' => 'Современная американская писательница.',
            ],
            [
                'name' => 'Борис Васильев',
                'slug' => 'boris-vasilev',
                'bio' => 'Советский и российский писатель, автор военной прозы.',
            ],
            [
                'name' => 'Дж. К. Роулинг',
                'slug' => 'jk-rowling',
                'bio' => 'Британская писательница, автор серии о Гарри Поттере.',
            ],
        ] as $authorRow) {
            $authors[$authorRow['slug']] = Author::updateOrCreate(['slug' => $authorRow['slug']], $authorRow);
        }

        $books = [
            [
                'slug' => '1984',
                'title' => '1984',
                'description' => "Роман о государстве тотального наблюдения, в котором контроль над памятью важнее оружия.\n\nВ клубе эту книгу читают ради разговоров о языке, страхе и привычке подстраиваться под систему.",
                'language' => 'ru',
                'isbn' => '9785171482091',
                'pages' => 352,
                'published_at' => '2020-01-10 10:00:00',
                'cover_path' => 'images/covers/1984.png',
                'price_cents' => 39900,
                'author_slugs' => ['george-orwell'],
                'genre_slugs' => ['dystopia', 'modern-prose'],
                'chapters' => [
                    [
                        'number' => 1,
                        'title' => 'Глава 1. Дневник и тревога',
                        'body' => "Уинстон возвращается домой и пытается поймать редкое мгновение тишины. Он открывает дневник, хотя сам жест записи уже похож на преступление.\n\nДля клуба эта глава важна как вход в пространство внутренней свободы: человек еще не сопротивляется открыто, но уже отказывается жить совсем без личной речи.",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Глава 2. Язык страха',
                        'body' => "Соседи, дети, лозунги, обязательная лояльность — в быту романа почти нет нейтральных мест. Страх становится не событием, а средой.\n\nВ обсуждении обычно всплывает вопрос: где проходит граница между осторожностью и внутренним согласием?",
                    ],
                ],
            ],
            [
                'slug' => 'dune',
                'title' => 'Дюна',
                'description' => "Эпический роман о власти, пророчествах и цене выживания на планете Арракис.\n\nЭто одна из тех книг, где клубу интересно обсуждать не только сюжет, но и устройство мира: религию, экосистему, колониальную оптику и харизму лидеров.",
                'language' => 'ru',
                'isbn' => '9785041101244',
                'pages' => 704,
                'published_at' => '2021-03-15 10:00:00',
                'cover_path' => 'images/covers/dune.png',
                'price_cents' => 89900,
                'author_slugs' => ['frank-herbert'],
                'genre_slugs' => ['science-fiction'],
                'chapters' => [
                    [
                        'number' => 1,
                        'title' => 'Глава 1. Испытание болью',
                        'body' => "Сцена с гом-джаббаром сразу задает масштаб романа: политика здесь начинается с дисциплины тела и характера.\n\nОбычно именно в этой главе участники спорят, чему именно учит Пола жестокое испытание: самоконтролю, подчинению или взрослению.",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Глава 2. Дом Атрейдесов',
                        'body' => "Переезд на Арракис разворачивается как красивый политический ритуал, за которым уже чувствуется ловушка.\n\nХорошая глава для разговора о лидерстве и о том, почему благородные намерения не защищают от имперских механизмов.",
                    ],
                    [
                        'number' => 3,
                        'title' => 'Глава 3. Пустыня как испытание',
                        'body' => "Арракис перестает быть декорацией и становится полноценной силой, меняющей людей и стратегии.\n\nЧитатели клуба часто обсуждают, как среда воспитывает персонажей сильнее, чем идеологии.",
                    ],
                ],
            ],
            [
                'slug' => 'one-hundred-years-of-solitude',
                'title' => 'Сто лет одиночества',
                'description' => "Семейная сага о памяти, повторении и том, как частная история постепенно превращается в миф.\n\nКнига отлично работает в формате клуба: каждая глава рождает собственную линию разговора о любви, власти, времени и наследуемых ошибках.",
                'language' => 'ru',
                'isbn' => '9785171203245',
                'pages' => 544,
                'published_at' => '2019-08-20 10:00:00',
                'author_slugs' => ['gabriel-garcia-marquez'],
                'genre_slugs' => ['magical-realism', 'modern-prose'],
                'chapters' => [
                    [
                        'number' => 1,
                        'title' => 'Глава 1. Макондо начинается',
                        'body' => "Первые страницы строят мир, в котором чудо ощущается почти бытовым явлением. Макондо рождается на стыке памяти, фантазии и воли к началу.\n\nЭта глава часто помогает группе настроиться на особый ритм чтения, где логика сна и история семьи сосуществуют без конфликта.",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Глава 2. Время кружит',
                        'body' => "Имена повторяются, судьбы рифмуются, а ощущение будущего уже смешано с обреченностью.\n\nНа встречах тут обычно говорят о повторяемости семейных сценариев и о том, что в романе память бывает тяжелее фактов.",
                    ],
                ],
            ],
            [
                'slug' => 'drive-your-plow-over-the-bones-of-the-dead',
                'title' => 'Веди свой плуг по костям мертвецов',
                'description' => "Ироничный, тревожный и очень клубный роман о справедливости, одиночестве и праве человека говорить от имени собственной чувствительности.\n\nЭта книга особенно хороша для вдумчивых обсуждений морали и того, как общество маркирует неудобных людей.",
                'language' => 'ru',
                'isbn' => '9785171466527',
                'pages' => 320,
                'published_at' => '2022-02-02 10:00:00',
                'author_slugs' => ['olga-tokarczuk'],
                'genre_slugs' => ['modern-prose', 'essays'],
                'chapters' => [
                    [
                        'number' => 1,
                        'title' => 'Глава 1. Зимний край',
                        'body' => "Небольшое приграничное пространство сразу собирается как мир подозрений, одиночества и странных связей между людьми.\n\nВ этой главе читатели обычно присматриваются к рассказчице: насколько ей можно доверять и почему ее голос цепляет так быстро.",
                    ],
                    [
                        'number' => 2,
                        'title' => 'Глава 2. Несовпадение с нормой',
                        'body' => "Роман все отчетливее показывает, как легко общество объявляет человека неудобным и смешным, если он не вписывается в местные правила здравого смысла.\n\nЗдесь клуб часто говорит о возрасте, одиночестве и праве на собственный взгляд.",
                    ],
                ],
            ],
            [
                'slug' => 'master-i-margarita',
                'title' => 'Мастер и Маргарита',
                'description' => 'Роман о любви, добре и зле, Москве и мистическом Воланде — один из столпов русской литературы.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 416,
                'published_at' => '2018-05-01 10:00:00',
                'cover_path' => 'images/covers/master-i-margarita.png',
                'price_cents' => 49900,
                'author_slugs' => ['mikhail-bulgakov'],
                'genre_slugs' => ['classics', 'magical-realism'],
                'chapters' => [
                    [
                        'number' => 1,
                        'title' => 'Глава 1. Никогда не разговаривайте с неизвестными',
                        'body' => 'Лирический герой встречает странного иностранца…',
                    ],
                ],
            ],
            [
                'slug' => 'graf-monte-kristo',
                'title' => 'Граф Монте-Кристо',
                'description' => 'Месть и милосердие, узник замка Иф и загадочный граф.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 928,
                'published_at' => '2017-03-10 10:00:00',
                'cover_path' => 'images/covers/Aleksandr_Dyuma__Graf_MonteKristo.jpeg',
                'price_cents' => 69900,
                'author_slugs' => ['alexandre-dumas'],
                'genre_slugs' => ['historical-novel', 'classics'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть первая', 'body' => 'Молодого моряка предают…'],
                ],
            ],
            [
                'slug' => 'vlastelin-kolec-vozvraschenie-korolya',
                'title' => 'Властелин колец: Возвращение короля',
                'description' => 'Финал эпопеи о Кольце Всевластия и войне за Средиземье.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 512,
                'published_at' => '2020-11-15 10:00:00',
                'cover_path' => 'images/covers/Dzhon_R._R._Tolkin__Vlastelin_Kolets_Vozvraschenie_korolya.jpeg',
                'price_cents' => 89900,
                'author_slugs' => ['jrr-tolkien'],
                'genre_slugs' => ['fantasy', 'science-fiction'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Глава 1', 'body' => 'Фродо и Сэм продолжают путь…'],
                ],
            ],
            [
                'slug' => 'burya-mechey',
                'title' => 'Буря мечей',
                'description' => 'Третья книга цикла «Песнь льда и пламени» — интриги, битвы и судьбы домов.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 992,
                'published_at' => '2021-06-01 10:00:00',
                'cover_path' => 'images/covers/Dzhordzh_Martin__Burya_mechej.jpeg',
                'price_cents' => 79900,
                'author_slugs' => ['george-rr-martin'],
                'genre_slugs' => ['fantasy'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Пролог', 'body' => 'Действие разворачивается на Островах…'],
                ],
            ],
            [
                'slug' => 'krutoj-marshrut',
                'title' => 'Крутой маршрут',
                'description' => 'Мемуары о ГУЛАГе и стойкости человека.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 368,
                'published_at' => '2019-01-20 10:00:00',
                'cover_path' => 'images/covers/Evgeniya_Ginzburg__Krutoj_marshrut.jpeg',
                'price_cents' => 44900,
                'author_slugs' => ['evgeniya-ginzburg'],
                'genre_slugs' => ['essays', 'modern-prose'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть I', 'body' => 'Воспоминания о аресте…'],
                ],
            ],
            [
                'slug' => 'zelenaya-milya',
                'title' => 'Зелёная миля',
                'description' => 'История тюремного надзирателя и загадочного заключённого.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 448,
                'published_at' => '2018-09-01 10:00:00',
                'cover_path' => 'images/covers/Stiven_King__Zelenaya_milya.jpeg',
                'price_cents' => 54900,
                'author_slugs' => ['stephen-king'],
                'genre_slugs' => ['modern-prose'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть 1', 'body' => 'Блок смертников…'],
                ],
            ],
            [
                'slug' => 'priklyucheniya-sherloka-holmsa',
                'title' => 'Все приключения Шерлока Холмса',
                'description' => 'Сборник знаменитых детективных историй.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 880,
                'published_at' => '2016-04-12 10:00:00',
                'cover_path' => 'images/covers/Artur_Konan_Dojl__Vse_priklyucheniya_Sherloka_Holmsa_sbornik.jpeg',
                'price_cents' => 59900,
                'author_slugs' => ['arthur-conan-doyle'],
                'genre_slugs' => ['detective', 'classics'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Этюд в багровых тонах', 'body' => 'Доктор Ватсон знакомится с Холмсом…'],
                ],
            ],
            [
                'slug' => 'unesennye-vetrom',
                'title' => 'Унесённые ветром',
                'description' => 'Эпическая история любви на фоне Гражданской войны в США.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 864,
                'published_at' => '2015-07-01 10:00:00',
                'cover_path' => 'images/covers/Margaret_Mitchell__Unesennye_vetrom.jpeg',
                'price_cents' => 62900,
                'author_slugs' => ['margaret-mitchell'],
                'genre_slugs' => ['historical-novel', 'classics'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть I', 'body' => 'Тара…'],
                ],
            ],
            [
                'slug' => 'prisluga',
                'title' => 'Прислуга',
                'description' => 'Роман о жизни домработниц на юге США 1960-х.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 544,
                'published_at' => '2022-04-01 10:00:00',
                'cover_path' => 'images/covers/Ketrin_Stokett__Prisluga.jpeg',
                'price_cents' => 52900,
                'author_slugs' => ['kathryn-stockett'],
                'genre_slugs' => ['modern-prose'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Глава 1', 'body' => 'Эйбилин…'],
                ],
            ],
            [
                'slug' => 'v-spiskah-ne-znachilsya',
                'title' => 'В списках не значился',
                'description' => 'Военная повесть о солдате и человеческом достоинстве.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 256,
                'published_at' => '2014-05-09 10:00:00',
                'cover_path' => 'images/covers/Boris_Vasilev__V_spiskah_ne_znachilsya.jpeg',
                'price_cents' => 39900,
                'author_slugs' => ['boris-vasilev'],
                'genre_slugs' => ['modern-prose'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть 1', 'body' => 'Фронт…'],
                ],
            ],
            [
                'slug' => 'garri-potter-i-uznik-azkabana',
                'title' => 'Гарри Поттер и узник Азкабана',
                'description' => 'Третья книга о юном волшебнике и побеге Сириуса Блэка.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 528,
                'published_at' => '2023-01-10 10:00:00',
                'cover_path' => 'images/covers/__Garri_Potter_i_uznik_Azkabana.jpeg',
                'price_cents' => 74900,
                'author_slugs' => ['jk-rowling'],
                'genre_slugs' => ['fantasy'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Глава 1', 'body' => 'Гарри снова в Хогвартсе…'],
                ],
            ],
            [
                'slug' => 'graf-monte-kristo-tom-i',
                'title' => 'Граф Монте-Кристо. Том I',
                'description' => 'Первый том романа Александра Дюма.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 480,
                'published_at' => '2017-03-10 10:00:00',
                'cover_path' => 'images/covers/Aleksandr_Dyuma__Graf_MonteKristo._Tom_I.jpeg',
                'price_cents' => 34900,
                'author_slugs' => ['alexandre-dumas'],
                'genre_slugs' => ['historical-novel'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть I', 'body' => 'Марсель…'],
                ],
            ],
            [
                'slug' => 'graf-monte-kristo-tom-ii',
                'title' => 'Граф Монте-Кристо. Том II',
                'description' => 'Второй том романа Александра Дюма.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 448,
                'published_at' => '2017-03-11 10:00:00',
                'cover_path' => 'images/covers/Aleksandr_Dyuma__Graf_MonteKristo._Tom_II.jpeg',
                'price_cents' => 34900,
                'author_slugs' => ['alexandre-dumas'],
                'genre_slugs' => ['historical-novel'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть III', 'body' => 'Продолжение истории…'],
                ],
            ],
            [
                'slug' => 'unesennye-vetrom-tom-2',
                'title' => 'Унесённые ветром. Том 2',
                'description' => 'Продолжение эпической саги Маргарет Митчелл.',
                'language' => 'ru',
                'isbn' => null,
                'pages' => 720,
                'published_at' => '2015-07-02 10:00:00',
                'cover_path' => 'images/covers/Margaret_Mitchell__Unesennye_vetrom._Tom_2.jpeg',
                'price_cents' => 58900,
                'author_slugs' => ['margaret-mitchell'],
                'genre_slugs' => ['historical-novel'],
                'chapters' => [
                    ['number' => 1, 'title' => 'Часть II', 'body' => 'Продолжение…'],
                ],
            ],
        ];

        foreach ($books as $definition) {
            $book = Book::updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'title' => $definition['title'],
                    'description' => $definition['description'],
                    'language' => $definition['language'],
                    'isbn' => $definition['isbn'],
                    'pages' => $definition['pages'],
                    'published_at' => $definition['published_at'],
                    'created_by_user_id' => $moderator->id,
                    'cover_path' => $definition['cover_path'] ?? null,
                    'price_cents' => $definition['price_cents'] ?? null,
                    'currency' => $definition['currency'] ?? 'RUB',
                ]
            );

            $book->authors()->sync(
                collect($definition['author_slugs'])->map(fn ($slug) => $authors[$slug]->id)->all()
            );
            $book->genres()->sync(
                collect($definition['genre_slugs'])->map(fn ($slug) => $genres[$slug]->id)->all()
            );

            foreach ($definition['chapters'] as $chapterData) {
                Chapter::updateOrCreate(
                    [
                        'book_id' => $book->id,
                        'number' => $chapterData['number'],
                    ],
                    [
                        'title' => $chapterData['title'],
                        'body' => $chapterData['body'],
                        'is_published' => true,
                        'is_discussion_visible' => true,
                        'published_at' => now()->subDays(14 - $chapterData['number']),
                    ]
                );
            }
        }

        $book1984 = Book::where('slug', '1984')->first();
        $dune = Book::where('slug', 'dune')->first();

        if ($book1984) {
            Review::updateOrCreate(
                ['book_id' => $book1984->id, 'user_id' => $reader->id],
                [
                    'rating' => 5,
                    'title' => 'Тяжелая и очень точная книга',
                    'body' => 'Перечитывать страшно, потому что роман слишком хорошо описывает, как язык и привычка могут сделать нас послушными. Для клубного чтения почти идеальный выбор.',
                    'status' => Review::STATUS_APPROVED,
                ]
            );
        }

        if ($dune) {
            Review::updateOrCreate(
                ['book_id' => $dune->id, 'user_id' => $moderator->id],
                [
                    'rating' => 5,
                    'title' => 'Большой роман для долгого разговора',
                    'body' => 'Понравилось, что за масштабным сюжетом все время чувствуется спор о власти и мифе. После встречи хочется продолжать обсуждение по главам.',
                    'status' => Review::STATUS_APPROVED,
                ]
            );
        }

        $wishlist = Wishlist::updateOrCreate(
            [
                'user_id' => $reader->id,
                'name' => 'Мой список чтения',
            ],
            [
                'is_public' => true,
            ]
        );

        foreach (Book::whereIn('slug', ['one-hundred-years-of-solitude', 'drive-your-plow-over-the-bones-of-the-dead'])->get() as $book) {
            WishlistItem::updateOrCreate(
                [
                    'wishlist_id' => $wishlist->id,
                    'book_id' => $book->id,
                ],
                [
                    'note' => $book->slug === 'one-hundred-years-of-solitude'
                        ? 'Хочу взять на ближайшее совместное чтение.'
                        : 'Интересна для осеннего цикла дискуссий.',
                ]
            );
        }

        $chapter = Chapter::whereHas('book', function ($query) {
            $query->where('slug', '1984');
        })->where('number', 1)->first();

        if ($chapter) {
            $comment = ChapterComment::updateOrCreate(
                [
                    'chapter_id' => $chapter->id,
                    'user_id' => $reader->id,
                    'parent_id' => null,
                ],
                [
                    'body' => 'Очень сильное начало. Сразу видно, что дневник здесь не просто вещь, а попытка сохранить собственный голос.',
                ]
            );

            ChapterComment::updateOrCreate(
                [
                    'chapter_id' => $chapter->id,
                    'user_id' => $moderator->id,
                    'parent_id' => $comment->id,
                ],
                [
                    'body' => 'Согласен. И еще интересно, что сопротивление начинается не с действия, а с формулировки мысли.',
                ]
            );
        }
    }
}
