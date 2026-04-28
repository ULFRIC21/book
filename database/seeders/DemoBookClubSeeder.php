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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoBookClubSeeder extends Seeder
{
    public function run()
    {
        $reader = User::updateOrCreate(
            ['email' => 'reader@bookclub.test'],
            [
                'name' => 'Анна Читатель',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $moderator = User::updateOrCreate(
            ['email' => 'moderator@bookclub.test'],
            [
                'name' => 'Илья Модератор',
                'password' => Hash::make('password'),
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

        $books = [
            [
                'slug' => '1984',
                'title' => '1984',
                'description' => "Роман о государстве тотального наблюдения, в котором контроль над памятью важнее оружия.\n\nВ клубе эту книгу читают ради разговоров о языке, страхе и привычке подстраиваться под систему.",
                'language' => 'ru',
                'isbn' => '9785171482091',
                'pages' => 352,
                'published_at' => '2020-01-10 10:00:00',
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
