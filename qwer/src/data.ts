export type Book = {
  id: string;
  title: string;
  author: string;
  year: number;
  genre: string;
  pages: number;
  rating: number;
  cover: string; // gradient
  description: string;
  chapters: number;
  reviews: number;
};

const covers = [
  "linear-gradient(135deg,#7c5cff 0%,#1a0f3a 100%)",
  "linear-gradient(135deg,#0a0a14 0%,#7c5cff 100%)",
  "linear-gradient(135deg,#b9a6ff 0%,#5a3df0 100%)",
  "linear-gradient(135deg,#5a3df0 0%,#0a0a14 100%)",
  "linear-gradient(135deg,#efeaff 0%,#7c5cff 100%)",
  "linear-gradient(135deg,#1a0f3a 0%,#b9a6ff 100%)",
];

export const books: Book[] = [
  {
    id: "1984",
    title: "1984",
    author: "Джордж Оруэлл",
    year: 1949,
    genre: "Антиутопия",
    pages: 328,
    rating: 4.8,
    cover: covers[0],
    description:
      "Роман о тоталитарном обществе, в котором каждое слово, жест и мысль контролируются. История Уинстона Смита — это попытка сохранить себя там, где личное упразднено окончательно.",
    chapters: 24,
    reviews: 142,
  },
  {
    id: "100-years",
    title: "Сто лет одиночества",
    author: "Габриэль Гарсиа Маркес",
    year: 1967,
    genre: "Магический реализм",
    pages: 480,
    rating: 4.7,
    cover: covers[1],
    description:
      "Семейная сага о памяти, повторении и о том, как частная история постепенно превращается в миф. Книга отлично работает в формате клуба: каждая глава — повод для долгого разговора.",
    chapters: 20,
    reviews: 98,
  },
  {
    id: "master",
    title: "Мастер и Маргарита",
    author: "Михаил Булгаков",
    year: 1967,
    genre: "Магический реализм",
    pages: 512,
    rating: 4.9,
    cover: covers[2],
    description:
      "Москва, дьявол, любовь и Понтий Пилат — всё в одной книге. Тот случай, когда после прочтения хочется немедленно обсудить каждую страницу.",
    chapters: 32,
    reviews: 211,
  },
  {
    id: "norwegian",
    title: "Норвежский лес",
    author: "Харуки Мураками",
    year: 1987,
    genre: "Современная проза",
    pages: 296,
    rating: 4.5,
    cover: covers[3],
    description:
      "История о памяти, утрате и взрослении. Тихая книга, которая громче, чем кажется.",
    chapters: 11,
    reviews: 76,
  },
  {
    id: "name-rose",
    title: "Имя розы",
    author: "Умберто Эко",
    year: 1980,
    genre: "Исторический детектив",
    pages: 624,
    rating: 4.6,
    cover: covers[4],
    description:
      "Средневековый монастырь, библиотека-лабиринт и расследование в семь дней. Идеальная книга для медленного клубного чтения.",
    chapters: 7,
    reviews: 88,
  },
  {
    id: "dune",
    title: "Дюна",
    author: "Фрэнк Герберт",
    year: 1965,
    genre: "Фантастика",
    pages: 688,
    rating: 4.7,
    cover: covers[5],
    description:
      "Песок, политика, пророчество. Эпос о власти и экологии, который не устаревает.",
    chapters: 48,
    reviews: 165,
  },
  {
    id: "kafka",
    title: "Процесс",
    author: "Франц Кафка",
    year: 1925,
    genre: "Проза XX века",
    pages: 232,
    rating: 4.4,
    cover: covers[0],
    description:
      "Йозефа К. судят, но никто не говорит за что. Книга, после которой по-другому смотришь на любую очередь.",
    chapters: 10,
    reviews: 54,
  },
  {
    id: "demons",
    title: "Бесы",
    author: "Фёдор Достоевский",
    year: 1872,
    genre: "Классика",
    pages: 720,
    rating: 4.6,
    cover: covers[2],
    description:
      "Роман-предупреждение о том, как идея способна сожрать человека и город целиком.",
    chapters: 36,
    reviews: 102,
  },
];

export type Review = {
  id: string;
  book: string;
  author: string;
  rating: number;
  date: string;
  title: string;
  text: string;
};

export const reviews: Review[] = [
  {
    id: "r1",
    book: "1984",
    author: "Анна Читатель",
    rating: 5,
    date: "28.04.2026",
    title: "Книга, которая читает тебя",
    text:
      "Перечитала спустя десять лет — и это совсем другая книга. Раньше пугала слежка, теперь пугает язык: новояз ощущается слишком знакомо.",
  },
  {
    id: "r2",
    book: "Сто лет одиночества",
    author: "Илья Модератор",
    rating: 5,
    date: "26.04.2026",
    title: "Семейная сага как миф",
    text:
      "Маркес не рассказывает историю — он её напевает. Лучше всего читается медленно, по 20 страниц в день, и обязательно в клубе.",
  },
  {
    id: "r3",
    book: "Мастер и Маргарита",
    author: "Мария Линк",
    rating: 5,
    date: "22.04.2026",
    title: "Каждый раз новая",
    text:
      "Шестое прочтение, и снова открыла для себя главы про Иешуа. Отдельный кайф — обсуждать в клубе чужие интерпретации.",
  },
  {
    id: "r4",
    book: "Норвежский лес",
    author: "Денис Тихий",
    rating: 4,
    date: "18.04.2026",
    title: "Тише, чем хочется",
    text:
      "Мураками умеет про тишину. Не самый сильный его роман, но самый личный — кажется, будто читаешь чужой дневник.",
  },
  {
    id: "r5",
    book: "Имя розы",
    author: "Ольга К.",
    rating: 5,
    date: "12.04.2026",
    title: "Библиотека как герой",
    text:
      "Главный герой здесь — библиотека. И это лучший герой книги.",
  },
  {
    id: "r6",
    book: "Дюна",
    author: "Артём Песок",
    rating: 5,
    date: "07.04.2026",
    title: "Песок, политика и пророчество",
    text:
      "Прочитал перед фильмом и понял, что фильм — это лишь обложка к роману. В клубе обсуждали 4 встречи подряд.",
  },
];

export type Discussion = {
  id: string;
  book: string;
  chapter: string;
  author: string;
  date: string;
  text: string;
  replies: number;
};

export const discussions: Discussion[] = [
  {
    id: "d1",
    book: "1984",
    chapter: "Глава 1. Дневник и тревога",
    author: "Анна Читатель",
    date: "28.04.2026",
    text:
      "Очень сильное начало. Сразу видно, что дневник здесь не просто вещь, а попытка сохранить собственный голос.",
    replies: 10,
  },
  {
    id: "d2",
    book: "1984",
    chapter: "Глава 1. Дневник и тревога",
    author: "Илья Модератор",
    date: "28.04.2026",
    text:
      "Согласен. И ещё интересно, что сопротивление начинается не с действия, а с формулировки мысли.",
    replies: 11,
  },
  {
    id: "d3",
    book: "Мастер и Маргарита",
    chapter: "Глава 2. Понтий Пилат",
    author: "Мария Линк",
    date: "27.04.2026",
    text:
      "Ершалаимская часть для меня — главная. Булгаков пишет историю как будто из памяти свидетеля.",
    replies: 7,
  },
  {
    id: "d4",
    book: "Сто лет одиночества",
    chapter: "Глава 5. Лёд и память",
    author: "Денис Тихий",
    date: "25.04.2026",
    text:
      "Сцена со льдом — это микро-роман внутри романа. И идеальный момент остановиться и обсудить, как Маркес работает со временем.",
    replies: 5,
  },
];

export type Club = {
  id: string;
  name: string;
  members: number;
  description: string;
  schedule: string;
};

export const clubs: Club[] = [
  {
    id: "c1",
    name: "Медленные чтения",
    members: 124,
    description: "Читаем по одной главе в неделю и подробно обсуждаем. Без спешки, без спойлеров.",
    schedule: "Четверг, 19:30",
  },
  {
    id: "c2",
    name: "Антиутопии и страх",
    members: 86,
    description: "Только мрачное: Оруэлл, Замятин, Этвуд, Маккарти. После каждой книги — групповая терапия.",
    schedule: "Воскресенье, 18:00",
  },
  {
    id: "c3",
    name: "Магический реализм",
    members: 152,
    description: "Маркес, Кортасар, Борхес и все, кто превращает реальность в миф.",
    schedule: "Среда, 20:00",
  },
  {
    id: "c4",
    name: "Классика без снобизма",
    members: 201,
    description: "Достоевский, Толстой, Чехов — без обязаловки и без школьного флёра.",
    schedule: "Понедельник, 19:00",
  },
];

export type EventItem = {
  id: string;
  title: string;
  date: string;
  place: string;
  description: string;
};

export const events: EventItem[] = [
  {
    id: "e1",
    title: "Встреча клуба «1984»",
    date: "12 мая 2026",
    place: "Онлайн, Zoom",
    description: "Обсуждаем первые шесть глав. Готовьте цитаты и неудобные вопросы.",
  },
  {
    id: "e2",
    title: "Лекция: Маркес и время",
    date: "18 мая 2026",
    place: "Москва, библиотека Достоевского",
    description: "Открытая лекция филолога Натальи С. о структуре «Ста лет одиночества».",
  },
  {
    id: "e3",
    title: "Книжный своп",
    date: "25 мая 2026",
    place: "Санкт-Петербург, кафе «Полка»",
    description: "Принесите книгу — унесите книгу. Без денег, только обмен и разговоры.",
  },
];

export type Post = {
  id: string;
  title: string;
  excerpt: string;
  date: string;
  author: string;
  readTime: string;
};

export const posts: Post[] = [
  {
    id: "p1",
    title: "Как читать сложные книги и не сдаться на 50-й странице",
    excerpt: "Семь практических приёмов для тех, кто застрял на «Улиссе» или «Радуге тяготения».",
    date: "29.04.2026",
    author: "Редакция",
    readTime: "7 мин",
  },
  {
    id: "p2",
    title: "Зачем нужны книжные клубы в 2026 году",
    excerpt: "Алгоритмы советуют нам похожее, а клуб — другое. И в этом его ценность.",
    date: "21.04.2026",
    author: "Илья Модератор",
    readTime: "5 мин",
  },
  {
    id: "p3",
    title: "Вишлист как жанр",
    excerpt: "Маленькое эссе о том, как список книг становится автопортретом.",
    date: "15.04.2026",
    author: "Анна Читатель",
    readTime: "4 мин",
  },
];
