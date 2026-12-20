# Примеры шаблонов для 1С-Битрикс: страница услуг и FAQ-аккордеон

Этот репозиторий содержит примеры моего подхода к работе с 1С-Битрикс.

В коммерческих проектах я редко пишу компоненты с нуля (`component.php`). Обычно задача выглядит так: есть штатный компонент (например, `bitrix:news.detail`), и нужно сделать под него кастомный шаблон, чтобы контент редактировался через админку, а вёрстка точно соответствовала макету из Figma.

Шаблон основан на реальном проекте и обезличен для публикации: тексты, названия и иллюстрации заменены, структура блоков, логика вывода данных и интерактив сохранены.

Скриншоты ниже — превью вёрстки на тестовых данных из локального стенда, а не снимки с боевого сайта.

## Структура

```text
bitrix-custom-template-demo/
├── README.md
├── examples/
│   └── footer-faq.php
├── previews/
│   ├── faq-desktop.png
│   ├── faq-mobile.png
│   ├── services-hub-full.png
│   ├── services-hub-mobile.png
│   ├── services-hub-mobile-full.png
│   └── services-hub-preview.png
└── local/
    └── templates/
        └── .default/
            └── components/
                └── bitrix/
                    ├── news.detail/
                    │   └── services_hub/
                    │       ├── result_modifier.php
                    │       ├── template.php
                    │       ├── style.css
                    │       └── script.js
                    └── news.list/
                        └── faq_footer/
                            ├── result_modifier.php
                            ├── template.php
                            ├── style.css
                            └── script.js
```

## Первый пример: шаблон страницы услуг (`bitrix:news.detail`)

### Превью

<p align="center">
  <a href="previews/services-hub-full.png"><img src="previews/services-hub-preview.png" alt="Страница услуг — первый экран на десктопе" width="560"></a>
  <a href="previews/services-hub-mobile-full.png"><img src="previews/services-hub-mobile.png" alt="Страница услуг — первый экран на мобильном" width="150"></a>
</p>

<p align="center"><sub>Клик по превью открывает скриншот целиком: десктоп — 1235×6860, мобильный — 375×8582. Полный скриншот показывает всю страницу: блоки, прайс, пакеты, преимущества и свёрнутые строки с «Показать ещё».</sub></p>

* **`result_modifier.php`** — подготовка данных до передачи в шаблон:
  * Три inline SVG-иконки для бейджей hero-блока (циклически повторяются в шаблоне).
  * Выбор изображения для hero из `DETAIL_PICTURE` или `PREVIEW_PICTURE` (первое непустое).
  * Сборка HTML-полей из админки в готовые строки: `SCOPE_NOTE_BEFORE` и `SCOPE_NOTE_AFTER` (`SCOPE_LEAD_BEFORE` / `SCOPE_LEAD_AFTER`), `PRICING_INTRO` (`PRICING_LEAD`), `PRICING_TABLE_HEAD` (`PRICING_HEAD`). Поддерживаются массивы значений и одиночные строки; значения склеиваются через `<br>`.
* **`template.php`** — только вывод:
  * Никаких запросов к БД и обработки данных.
  * Чистый HTML + PHP-циклы и условия по готовому массиву `$arResult`.
  * Вся страница выводится только при `SHOW_LANDING = '1'`.
  * Блоки: breadcrumbs, hero, «Что входит в работу», стоимость услуг и дополнительные опции, таблицы этапов и требований, пакетные предложения, условия и форматы, «Как мы работаем», блок-призыв, преимущества.
  * Текстовые поля экранируются через `htmlspecialcharsbx`; HTML-свойства (описания, вступление, таблицы) выводятся осознанно без экранирования.
  * Семантическая вёрстка на Flexbox/Grid.
* **`style.css`** — стили компонента (BEM-подобное именование, без инлайнов):
  * Адаптивная сетка и типографика до 320px.
  * Карточки, прайс-строки, таблицы с горизонтальной прокруткой на узких экранах.
  * Состояния скрытых строк для «Показать ещё».
* **`script.js`** — интерактив компонента:
  * «Показать ещё» / «Скрыть» для дополнительных опций (`.hub-options`) и групп таблиц (`.hub-info`).
  * Для работы нужен jQuery, подключённый на странице.

## Ожидаемые данные инфоблока

Шаблон работает со свойствами элемента инфоблока. Основные коды:

| Группа | Свойства |
| :--- | :--- |
| Управление и hero | `SHOW_LANDING`, `BADGES`, `LEAD_HTML`, `DETAIL_PICTURE` / `PREVIEW_PICTURE`, `DETAIL_TEXT` |
| Вступление | `SCOPE_TITLE`, `SCOPE_NOTE_BEFORE`, `SCOPE_NOTE_AFTER`, `SCOPE_ITEMS` |
| Стоимость | `PRICING_TITLE`, `PRICING_INTRO`, `PRICING_TABLE_HEAD`, `PRICING_TABLE_ROWS` |
| Доп. услуги | `OPTIONS_HEADING`, `OPTIONS_TAGS`, `OPTIONS_VISIBLE`, `OPTIONS_ROWS` |
| Таблицы этапов | `INFO_TABLES`, `INFO_TABLE_TITLES` |
| Пакеты | `PACKAGES_TITLE`, `PACKAGES_ROWS` |
| Условия | `TERMS_TITLE`, `TERMS_COLUMNS` |
| Блок-призыв | `CALLOUT_TITLE`, `CALLOUT_LEFT`, `CALLOUT_RIGHT`, `CALLOUT_TEXT` |
| Преимущества | `BENEFITS_TITLE`, `BENEFITS_ITEMS`, `BENEFITS_ICONS` |

Тексты кнопок можно переопределить через параметры компонента `HERO_BUTTON_TEXT` и `PRICING_BUTTON_TEXT` (по умолчанию — «Оставить заявку»).

## Что важно для работы

* Для «Показать ещё» в `.hub-options` и `.hub-info` используется разметка и классы из `template.php`; `script.js` рассчитан именно на эти селекторы.
* Для интерактива `script.js` нужен jQuery, подключённый на странице.
* Множественные свойства (например, `OPTIONS_TAGS`) в шаблоне разбираются по разделителю `;`.

## Второй пример: FAQ-аккордеон в футере (`bitrix:news.list`)

### Превью

<p align="center">
  <a href="previews/faq-desktop.png"><img src="previews/faq-desktop.png" alt="FAQ-аккордеон на десктопе: открыт первый вопрос" width="560"></a>
  <a href="previews/faq-mobile.png"><img src="previews/faq-mobile.png" alt="FAQ-аккордеон на мобильном: открыт первый вопрос" width="150"></a>
</p>

**Назначение.** FAQ-блок, который выводится внизу сайта (в `footer.php`) и показывает вопросы и ответы того раздела, на котором находится посетитель. На страницу — один элемент инфоблока: в свойстве `URL_RAZDELA` хранится путь раздела, и фильтр компонента находит только его.

### Поля инфоблока

| Поле | Тип | Описание |
| :--- | :--- | :--- |
| `NAME` | строка | «Название блока» — заголовок FAQ на странице. Если не заполнено, берётся стандартное имя элемента (`$arItem['NAME']`). |
| `URL_RAZDELA` | строка | Путь раздела, на котором показывать блок, например `/konsultaciya-po-zhilishchnym-sporam/`. По нему срабатывает фильтр. |
| `ANSWER` | HTML/текст, множественное | Вопросы и ответы. У свойства должна быть включена галка «Выводить поле для описания значения»: в описании (`DESCRIPTION[$i]`) хранится вопрос, в значении (`~VALUE[$i]`) — ответ вида `['TEXT' => '<p>HTML</p>', 'TYPE' => 'HTML']` (допускается и обычная строка). |

### Вызов в `footer.php`

Готовый пример для вставки в `footer.php` с комментариями и пояснениями — в файле [`examples/footer-faq.php`](examples/footer-faq.php).

```php
<?php
\Bitrix\Main\Loader::includeModule('iblock');

$GLOBALS['FAQ_FILTER'] = array(
    'IBLOCK_ID' => 29,
    'ACTIVE' => 'Y',
    'PROPERTY_URL_RAZDELA' => $APPLICATION->GetCurPage(),
);

$APPLICATION->IncludeComponent(
    'bitrix:news.list',
    'faq_footer',
    array(
        'IBLOCK_ID' => 29,
        'FILTER_NAME' => 'FAQ_FILTER',
        'PROPERTY_CODE' => array('NAME', 'ANSWER'),
        'NEWS_COUNT' => 1,
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => 3600,
        'CACHE_FILTER' => 'Y',
        'SET_STATUS_404' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'ADD_SECTIONS_CHAIN' => 'N',
    ),
    false
);
?>
```

**Почему обязателен `PROPERTY_CODE`.** По умолчанию `bitrix:news.list` не подтягивает свойства элементов в `$arResult['ITEMS']['PROPERTIES']`. Без `'PROPERTY_CODE' => array('NAME', 'ANSWER')` в шаблон не попадут ни заголовок блока, ни сами вопросы с ответами, и аккордеон просто не выведется.

### Что умеет пример

* **Кэширование компонента:** `CACHE_TYPE => 'A'`, `CACHE_TIME => 3600` и `CACHE_FILTER => 'Y'` — отдельный кэш на каждый фильтр, то есть на каждую страницу раздела.
* **Логика отделена от вёрстки:** вся подготовка данных живёт в `result_modifier.php`, в `template.php` — только циклы и HTML.
* **Безопасность:** вопросы экранируются через `htmlspecialcharsbx`; HTML-ответы выводятся как есть, потому что это доверенный контент из админки.
* **Доступный аккордеон:** кнопка с `aria-expanded` и `aria-controls`, уникальный `id` у каждого ответа, видимый фокус через `:focus-visible`.
* **jQuery-делегирование:** обработчик вешается на `document`, поэтому скрипт не ломается при кэшировании и повторной отрисовке блока.
* **Чистый рендер:** блок без живых ответов не выводится вовсе; `SET_STATUS_404 => 'N'` и отключённые цепочки (`INCLUDE_IBLOCK_INTO_CHAIN`, `ADD_SECTIONS_CHAIN`) не мешают навигации сайта.

### Файлы шаблона

`local/templates/.default/components/bitrix/news.list/faq_footer/`:

* `result_modifier.php` — собирает `FAQ_BLOCKS` из `ITEMS`: заголовок блока, вопросы, HTML-ответы, уникальные `id`; пропускает пустые ответы и блоки без них.
* `template.php` — только вывод: `<section class="faq">` → контейнер → заголовок → список аккордеона.
* `style.css` — стили в палитре блока (акцент `#0F766E`, фон `#F3F5F2`, текст `#17211E`), только scoped-классы `.faq__*`, адаптив до 640px.
* `script.js` — открытие/закрытие ответа через jQuery `slideDown`/`slideUp` и переключение `aria-expanded` и класса `active`.

## Мой подход к Битрикс-разработке

1. **Контент — в админке:** Тексты, цены, иконки и списки должны меняться через свойства инфоблока, а не правкой кода.
2. **Разделение логики и представления:** `result_modifier` готовит данные, `template` только рисует. Это упрощает поддержку и передачу проекта другому разработчику.
3. **Безопасность:** Данные экранируются до вывода, а HTML-поля выводятся только там, где это предусмотрено контентом.
4. **Соответствие макету:** Вёрстка собирается на Flex/Grid, адаптив до 320px, точное соответствие ТЗ без самодеятельности.
5. **Интерактив без магии:** Скрытие строк и «Показать ещё» работают на jQuery и не ломают разметку блоков.

---

*Это обезличенная версия реального шаблона, опубликованная для демонстрации подхода. В проектах я также работаю с кэшированием, компонентами каталога и сложными выборками.*
