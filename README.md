# Weblegko UI

Weblegko UI — библиотека Blade-компонентов для WordPress-тем на Roots Sage 11 и Acorn 6. Компоненты повторяют дизайн, API и поведение [shadcn/ui](https://ui.shadcn.com) и работают на Tailwind CSS 4 и Alpine.js.

Пакет: `weblegko/ui`  
Namespace: `Weblegko\UI\`  
Текущий статус: `0.1.0` — **unreleased**, пакет ещё не опубликован на Packagist.

> Целевой (будущий) адрес документации: `https://ui.weblegko.ru`. Сайт ещё не опубликован: ссылки ниже указывают на планируемый адрес и могут не открываться до развёртывания документации. Публичный домен не назначен и не должен выдаваться за уже работающий сайт.

## Назначение и область поддержки

Библиотека даёт готовые Blade-компоненты с префиксом `ui::`, светлую и тёмную палитры, варианты Button/Badge/Alert/Toggle, набор Lucide-иконок и Alpine-модули для интерактивных компонентов.

Поддерживается:

- WordPress + Roots Sage 11 + Acorn 6.
- Tailwind CSS 4 и сборка ассетов через Vite в теме потребителя.
- Alpine.js 3: тему подключает Alpine сама, библиотека только регистрирует в нём свои модули.
- PHP 8.4 и выше.

Не поддерживается:

- Laravel, Livewire, Inertia, Vue и React.
- Свойство `asChild`. У Button и Badge вместо него есть `href` или `as="a"`.
- Готовая сборка CSS/JS и asset publishing. Пакет поставляет исходные файлы, которые собирает Vite темы.
- Собственный переключатель темы и масштабирование root font-size. Это ответственность темы.

## Требования

| Компонент | Требование | Примечание |
| --- | --- | --- |
| PHP | `^8.4` | Указано в `composer.json` пакета. |
| WordPress | WordPress-сайт с темой Sage | В Playground проверено на WordPress 7.2. |
| Roots Sage | Sage 11 | Тема подключает `roots/acorn` и Vite-сборку. |
| Acorn | 6.x | В Playground и независимой проверке использован `roots/acorn` 6.4.0. Пакет объявляет провайдера в `extra.acorn.providers`. |
| Tailwind CSS | 4.x | Нужен для обработки `weblegko-ui.css`, токенов и классов из шаблонов. |
| Vite | Vite темы | В Playground и Sage 11 используется Vite 8 c `@tailwindcss/vite`. |
| Alpine.js | 3.x | Тема устанавливает и запускает Alpine; пакет его не импортирует и не бандлит. |
| Node.js | `>=22.13.0` | Требование Sage 11 для сборки ассетов; проверено на Node 24. |
| Composer | 2.x | Для установки пакета и зависимостей. |

## Установка через Composer

### Текущее состояние: 0.1.0 не опубликован

Пакет ещё не загружен на Packagist и не имеет публичного VCS-репозитория. До первого релиза его подключают к теме через локальный Composer path repository.

В `composer.json` темы укажите путь к исходникам пакета (относительно `composer.json` темы; замените `../path/to/weblegko-ui` на свой путь) и требование `@dev`:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../path/to/weblegko-ui"
    }
  ],
  "require": {
    "weblegko/ui": "@dev"
  }
}
```

Затем выполните в каталоге темы:

```bash
composer update weblegko/ui
```

Composer установит пакет в `vendor/weblegko/ui`. Для локальной разработки можно добавить `"options": { "symlink": true }` в описание repository, чтобы правки были видны без повторного `composer update`. Не указывайте в общем `composer.json` абсолютный путь с машины другого разработчика или сервера.

### После публикации

После выхода версии `0.1.0` и публикации пакета в VCS/Packagist установка будет такой:

```bash
composer require weblegko/ui
```

## Service Provider и Acorn Package Discovery

Пакет объявляет провайдера в своём `composer.json`:

```json
{
  "extra": {
    "acorn": {
      "providers": [
        "Weblegko\\UI\\WeblegkoServiceProvider"
      ]
    }
  }
}
```

Ручная регистрация провайдера не нужна: Acorn находит его при package discovery. Если пакет добавлен в существующий проект или Acorn сообщает об отсутствующем провайдере, обновите манифест:

```bash
wp acorn package:discover
```

После изменения состава пакета или провайдера очистите кеши Acorn:

```bash
wp acorn optimize:clear
```

`Weblegko\UI\WeblegkoServiceProvider`:

- объединяет конфигурацию пакета под ключом `weblegko-ui`;
- загружает Blade-шаблоны пакета в namespace `ui`;
- регистрирует namespace компонентов `Weblegko\UI\Components` для префикса `ui::`;
- добавляет алиасы `ui::switch` (`SwitchControl`) и `ui::empty` (`EmptyState`), потому что `switch` и `empty` зарезервированы в PHP;
- добавляет макрос `twMerge` для `ComponentAttributeBag`;
- регистрирует публикацию конфигурации с тегом `weblegko-ui-config`.

## Подключение CSS и JavaScript

Пакет не содержит собранных ассетов. Тема импортирует исходные файлы из `vendor/weblegko/ui/resources/`.

### CSS и Tailwind `@source`

В `resources/css/app.css` темы подключите стили пакета после импортов Tailwind и добавьте пути к файлам пакета для сканирования классов:

```css
@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";

@source "../../app/**/*.php";
@source "../**/*.blade.php";
@source "../**/*.js";
@source "../../vendor/weblegko/ui/resources/views/**/*.blade.php";
@source "../../vendor/weblegko/ui/src/**/*.php";
@source "../../vendor/weblegko/ui/resources/js/**/*.js";
```

Пути выше предполагают, что тема находится в `web/app/themes/<theme>`, а Composer установил пакет в `vendor/` темы. Если `vendor` расположен в другом месте, измените относительные пути. Не используйте абсолютные пути из Playground.

`weblegko-ui.css`:

- импортирует `tw-animate.css`;
- содержит токены светлой темы в `:root` и тёмной в `.dark`;
- содержит `@theme inline`, кастомные варианты `dark`, `data-open`, `data-closed`, `data-checked`, `data-unchecked`, `data-selected`, `data-disabled`, `data-active`, `data-horizontal`, `data-vertical`;
- содержит базовые стили scroll area, sidebar, resizable, tooltip, shimmer, caret и правила перевода 1px-утилит в rem;
- сам содержит относительные `@source` для Blade/PHP/JS пакета; явные пути темы выше дублируют их для наглядности и страхуют сборку.

### JavaScript и Alpine.js

Тема устанавливает Alpine.js:

```bash
npm install alpinejs
```

В `resources/js/app.js` темы импортируйте `install` и вызовите его до `Alpine.start()`:

```js
import Alpine from 'alpinejs';
import { install } from '../../vendor/weblegko/ui/resources/js/ui.js';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();
```

`install(Alpine)` регистрирует Alpine-модули всех интерактивных компонентов. Функция идемпотентна: повторный вызов с тем же экземпляром Alpine ничего не делает. Если тема уже запускает Alpine в другом месте, не подключайте вторую копию Alpine; вызовите `install(Alpine)` до `Alpine.start()`.

Статические компоненты (Button, Badge, Card, Table, Separator и другие) JavaScript не требуют. Интерактивные компоненты (Dialog, Dropdown Menu, Select, Tabs, Accordion, Sidebar, Carousel и другие) без `install(Alpine)` не будут работать.

### Vite

У пакета нет собственного Vite-плагина. Используйте стандартную сборку Sage 11 с Tailwind CSS 4. Убедитесь, что layout темы загружает входные файлы через `@vite`:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

Проверьте production-сборку:

```bash
npm run build
```

## Использование Blade-компонентов

Компоненты доступны с префиксом `ui::`:

```blade
<x-ui::button>Save changes</x-ui::button>

<x-ui::button variant="outline" size="sm">
    Cancel
</x-ui::button>

<x-ui::button href="/settings/" variant="ghost">
    Open settings
</x-ui::button>

<x-ui::input placeholder="Email address" />
```

`<x-ui::button>` соответствует классу `Weblegko\UI\Components\Button` и шаблону `resources/views/components/button.blade.php`. Подкомпоненты используют kebab-case, например `<x-ui::dialog-trigger>` — `DialogTrigger`.

Исключения из-за зарезервированных слов PHP:

```blade
<x-ui::switch name="airplane" />
<x-ui::empty>
    <x-ui::empty-title>Nothing found</x-ui::empty-title>
</x-ui::empty>
```

Композиция интерактивного компонента:

```blade
<x-ui::dialog>
    <x-ui::dialog-trigger>Open dialog</x-ui::dialog-trigger>
    <x-ui::dialog-content>
        <x-ui::dialog-header>
            <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
            <x-ui::dialog-description>Make changes and save when you are done.</x-ui::dialog-description>
        </x-ui::dialog-header>
        <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button>Save changes</x-ui::button>
        </x-ui::dialog-footer>
    </x-ui::dialog-content>
</x-ui::dialog>
```

Dialog Trigger и Dialog Close уже рендерят кнопку. Не вкладывайте в них `<x-ui::button>`: вложенные `<button>` — невалидный HTML.

Атрибуты `id`, `name`, `disabled`, `aria-*`, `data-*`, Alpine-директивы `x-*` и другие передаются на корневой элемент компонента. Слот `$slot` — анонимный; именованных слотов компоненты библиотеки не объявляют.

Аналога `asChild` нет. Для ссылок используйте `href` или `as="a"` у Button и Badge. У остальных компонентов триггеры обычно являются кнопками; ссылку можно стилизовать классами кнопки вручную.

## Конфигурация и публикация config

Провайдер объединяет настройки из `config/weblegko-ui.php` пакета с конфигурацией приложения. Чтобы изменить настройки, опубликуйте файл в тему:

```bash
wp acorn vendor:publish --tag=weblegko-ui-config
```

Команда создаёт `config/weblegko-ui.php` в проекте. После правки конфигурации очистите кеш:

```bash
wp acorn config:clear
wp acorn view:clear
```

При обновлении пакета уже опубликованный `config/weblegko-ui.php` не перезаписывается автоматически: Acorn не затирает пользовательские настройки. Чтобы получить новые ключи конфигурации после обновления пакета, сравните опубликованный файл с `vendor/weblegko/ui/config/weblegko-ui.php` и перенесите новые ключи вручную, либо выполните `wp acorn vendor:publish --tag=weblegko-ui-config --force` (это перезапишет файл, поэтому сохраните свои изменения заранее).

Доступные ключи:

| Ключ | По умолчанию | Компонент | Назначение |
| --- | --- | --- | --- |
| `button.variants` | `[]` | Button | Добавляет или заменяет варианты: `default`, `outline`, `secondary`, `ghost`, `destructive`, `link`. |
| `button.sizes` | `[]` | Button | Добавляет или заменяет размеры: `default`, `xs`, `sm`, `lg`, `icon`, `icon-xs`, `icon-sm`, `icon-lg`. |
| `badge.variants` | `[]` | Badge | Варианты: `default`, `secondary`, `destructive`, `outline`, `ghost`, `link`. |
| `alert.variants` | `[]` | Alert | Варианты: `default`, `destructive`. |
| `toggle.variants` | `[]` | Toggle | Варианты: `default`, `outline`. |
| `toggle.sizes` | `[]` | Toggle | Размеры: `default`, `sm`, `lg`. |
| `icon.prefix` | `'lucide'` | Icon | Префикс, который добавляется к имени иконки перед вызовом `svg()`. Должен совпадать с префиксом набора Lucide. |
| `class_groups` | `[]` | `ClassNames` | Дополнительные группы классов для `tailwind-merge` в его формате. |

Пример добавления варианта:

```php
'button' => [
    'variants' => [
        'brand' => 'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400',
    ],
    'sizes' => [
        'xl' => 'h-12 px-6 text-base',
    ],
],
```

Пользовательские варианты заменяют встроенные с тем же именем, потому что `Component::resolveVariant()` объединяет массивы через `array_merge($defaults, $custom)`. Если классы нового варианта не попали в CSS, добавьте конфигурацию темы в `@source`:

```css
@source "../../config/**/*.php";
```

Ключа `icon.set` больше нет: он не использовался компонентом `Icon` и удалён, чтобы не оставлять мёртвую настройку.

## Иконки Lucide и кеширование

Пакет зависит от `blade-ui-kit/blade-icons` и `mallardduck/blade-lucide-icons`. Компонент `x-ui::icon` вызывает helper `svg()` и добавляет префикс из `weblegko-ui.icon.prefix` (по умолчанию `lucide`), если имя ещё не начинается с него:

```blade
<x-ui::icon name="plus" />

<x-ui::icon name="info" class="size-5" aria-label="Information" />

<x-ui::icon name="info" size="6" title="Information" />
```

| Параметр | Назначение |
| --- | --- |
| `name` | Имя иконки Lucide. Можно передавать kebab-case или camelCase: компонент приводит имя через `Str::kebab()`. |
| `class` | Классы иконки; по умолчанию `size-4`. Пользовательские классы объединяются через `ClassNames::merge()`. |
| `size` | Если задан, добавляет класс `size-<значение>` (например, `size="6"` → `size-6`) и вытесняет прежний размер. |
| `strokeWidth` | Устанавливает атрибут `stroke-width`, если он не передан явно. |
| `aria-label`, `title` | Если есть непустая подпись или заголовок, компонент выставляет `aria-hidden="false"`; иначе `aria-hidden="true"`. |
| `aria-hidden` | Явно переданное значение не перезаписывается. |

Если иконка не найдена или `svg()` недоступен, компонент возвращает пустую строку. При `app.debug = true` возвращается HTML-комментарий с диагностическим сообщением, исключение не выбрасывается.

Префикс Weblegko UI задаётся в `config/weblegko-ui.php`:

```php
'icon' => [
    'prefix' => 'lucide',
],
```

Он должен совпадать с `prefix` набора Lucide в `config/blade-lucide-icons.php` (по умолчанию `lucide`). Если вы меняете префикс, меняйте оба значения. Для больших наборов иконок можно отключить регистрацию отдельных Blade-компонентов иконок в `config/blade-icons.php` (`components.disabled => true`): `x-ui::icon` использует helper `svg()`, а не компоненты отдельных иконок.

Blade Icons сканирует каталоги иконок. В production можно заранее собрать манифест:

```bash
wp acorn icons:cache
```

Очистить манифест:

```bash
wp acorn icons:clear
```

Команды необязательны: рендер работает и без кеша. Пересобирайте манифест после обновления пакетов иконок.

## Tailwind Merge и переопределение классов

Пакет использует `tales-from-a-dev/tailwind-merge-php` при рендере на PHP. Пользовательские классы передаются последними и перекрывают встроенные классы той же группы. Модификаторы (`md:`, `hover:`, `focus:`, `dark:`, `data-*`), arbitrary values (`w-[120px]`), отрицательные значения и состояния поддерживаются. Классы вне Tailwind и непересекающиеся классы сохраняются.

```blade
<x-ui::button class="h-12 px-8 bg-blue-600 hover:bg-blue-700">
    Brand button
</x-ui::button>

<x-ui::spinner class="size-8" />
```

Единый helper доступен через:

- `$attributes->twMerge([...])` в Blade-шаблонах компонентов;
- `$cx(...)` (`Component::cx()`) в PHP-классах компонентов;
- `Weblegko\UI\Support\ClassNames::merge(...)` при прямом вызове из PHP.

Чтобы перекрыть класс состояния, используйте тот же модификатор: `data-[side=right]:right-0` перекрывается через `data-[side=right]:right-4`, а не через `right-4`.

Дополнительные группы классов задаются в `config/weblegko-ui.php`:

```php
'class_groups' => [
    'my-size' => [['my-size' => ['sm', 'lg']]],
],
```

Формат `class_groups` соответствует формату `tailwind-merge`.

## Темизация и доступность

### Темизация

В `weblegko-ui.css` есть светлая палитра в `:root` и тёмная в `.dark`. Компоненты читают цвета только через CSS-переменные: `--background`, `--foreground`, `--card`, `--popover`, `--primary`, `--secondary`, `--muted`, `--accent`, `--destructive`, `--border`, `--input`, `--ring`, `--chart-1`…`--chart-5`, `--sidebar-*` и масштаб `--radius`.

Переопределяйте переменные после импорта `weblegko-ui.css`:

```css
:root {
    --primary: oklch(0.54 0.21 262);
    --primary-foreground: oklch(0.985 0 0);
    --radius: 0.75rem;
}

.dark {
    --primary: oklch(0.72 0.17 262);
    --primary-foreground: oklch(0.145 0 0);
}
```

Тёмная тема включается классом `dark` на `<html>` или любом предке. Библиотека не читает `prefers-color-scheme` автоматически и не содержит переключателя темы: добавьте класс в теме. Задавайте `dark:`-классы в своих вариантах, если они должны меняться в тёмной теме.

В `weblegko-ui.css` есть правила перевода 1px-утилит (`border`, `ring-*`, `h-px`, `w-px`, `outline`) в rem, чтобы размеры следовали root font-size. Базовое правило задаёт `html { font-size: 100%; }`; тема может управлять масштабом через root font-size. Скрипт масштабирования и переключатель темы из Playground в пакет не входят.

### Доступность

Компоненты следуют разметке и паттернам shadcn/ui:

- Dialog, Sheet, Drawer и Alert Dialog используют `role="dialog"`/`role="alertdialog"`, `aria-modal="true"`, портал в `body`, удержание фокуса, закрытие по Escape и возврат фокуса. Alert Dialog по умолчанию не закрывается кликом по подложке.
- Popover имеет `role="dialog"`, закрывается по Escape и клику вне; фокус-ловушкой в полном смысле не является.
- Tooltip открывается при hover/focus, имеет `role="tooltip"` и закрывается по Escape; он не назначает триггеру `aria-describedby` автоматически. Для icon-only кнопок добавляйте `aria-label` или видимый текст.
- Dropdown Menu, Menubar, Context Menu, Select, Combobox и Command поддерживают ролевые атрибуты и клавиатурную навигацию (стрелки, Home/End, Enter/Space, Escape). Триггер Context Menu — обычный `div` вне tab-порядка; добавьте свой доступный с клавиатуры элемент, если он нужен.
- Tabs используют `role="tablist"`, `role="tab"`, `aria-selected`, roving tabindex и `role="tabpanel"`.
- Accordion использует `aria-expanded`, `data-state`, нативные кнопки и навигацию стрелками.
- Toggle и Toggle Group используют `aria-pressed`; Checkbox и Switch — нативные input; Radio Group — `role="radiogroup"` и нативные radio; Slider — нативный `range`; Progress — `role="progressbar"` с рассчитанными `aria-value*`; Spinner — `role="status"` и `aria-label`.
- Видимый focus ring обеспечивается `focus-visible`-утилитами; disabled-элементы используют нативный `disabled`.
- Анимации scroll area, shimmer и другие учитывают `prefers-reduced-motion` там, где это реализовано в CSS.

Библиотека не проходила сторонний аудит WCAG. Тестируйте итоговые страницы с клавиатурой и скринридером. Ответственность автора: подписи для icon-only кнопок, связь Label с input через `for`/`id`, текст ошибок и `aria-invalid`, выбор подходящего типа диалога.

## Доступные компоненты

Документация содержит 70 страниц компонентов и паттернов. Некоторые страницы описывают паттерны на основе других примитивов: Data Table строится на Table и Alpine, Toast использует Sonner, Typography — набор Tailwind-утилит, Direction — атрибут `dir`. Icon — служебный компонент для SVG.

### Actions

| Компонент | Документация |
| --- | --- |
| Button | [Button](https://ui.weblegko.ru/components/button/) |
| Button Group | [Button Group](https://ui.weblegko.ru/components/button-group/) |
| Toggle | [Toggle](https://ui.weblegko.ru/components/toggle/) |
| Toggle Group | [Toggle Group](https://ui.weblegko.ru/components/toggle-group/) |
| Badge | [Badge](https://ui.weblegko.ru/components/badge/) |
| Kbd | [Kbd](https://ui.weblegko.ru/components/kbd/) |

### Forms

| Компонент | Документация |
| --- | --- |
| Input | [Input](https://ui.weblegko.ru/components/input/) |
| Input Group | [Input Group](https://ui.weblegko.ru/components/input-group/) |
| Textarea | [Textarea](https://ui.weblegko.ru/components/textarea/) |
| Label | [Label](https://ui.weblegko.ru/components/label/) |
| Field | [Field](https://ui.weblegko.ru/components/field/) |
| Checkbox | [Checkbox](https://ui.weblegko.ru/components/checkbox/) |
| Radio Group | [Radio Group](https://ui.weblegko.ru/components/radio-group/) |
| Switch | [Switch](https://ui.weblegko.ru/components/switch/) |
| Slider | [Slider](https://ui.weblegko.ru/components/slider/) |
| Select | [Select](https://ui.weblegko.ru/components/select/) |
| Native Select | [Native Select](https://ui.weblegko.ru/components/native-select/) |
| Input OTP | [Input OTP](https://ui.weblegko.ru/components/input-otp/) |
| Combobox | [Combobox](https://ui.weblegko.ru/components/combobox/) |
| Calendar | [Calendar](https://ui.weblegko.ru/components/calendar/) |
| Date Picker | [Date Picker](https://ui.weblegko.ru/components/date-picker/) |
| Questionnaire | [Questionnaire](https://ui.weblegko.ru/components/questionnaire/) |

### Weblegko Addons (Дополнительные компоненты / Addons)

| Компонент | Документация |
| --- | --- |
| Time Picker | [Time Picker](https://ui.weblegko.ru/components/time-picker/) |
| Date Time Picker | [Date Time Picker](https://ui.weblegko.ru/components/date-time-picker/) |

### Overlays

| Компонент | Документация |
| --- | --- |
| Dialog | [Dialog](https://ui.weblegko.ru/components/dialog/) |
| Alert Dialog | [Alert Dialog](https://ui.weblegko.ru/components/alert-dialog/) |
| Sheet | [Sheet](https://ui.weblegko.ru/components/sheet/) |
| Drawer | [Drawer](https://ui.weblegko.ru/components/drawer/) |
| Popover | [Popover](https://ui.weblegko.ru/components/popover/) |
| Hover Card | [Hover Card](https://ui.weblegko.ru/components/hover-card/) |
| Tooltip | [Tooltip](https://ui.weblegko.ru/components/tooltip/) |

### Menus

| Компонент | Документация |
| --- | --- |
| Dropdown Menu | [Dropdown Menu](https://ui.weblegko.ru/components/dropdown-menu/) |
| Context Menu | [Context Menu](https://ui.weblegko.ru/components/context-menu/) |
| Menubar | [Menubar](https://ui.weblegko.ru/components/menubar/) |
| Command | [Command](https://ui.weblegko.ru/components/command/) |

### Navigation

| Компонент | Документация |
| --- | --- |
| Sidebar | [Sidebar](https://ui.weblegko.ru/components/sidebar/) |
| Tabs | [Tabs](https://ui.weblegko.ru/components/tabs/) |
| Accordion | [Accordion](https://ui.weblegko.ru/components/accordion/) |
| Collapsible | [Collapsible](https://ui.weblegko.ru/components/collapsible/) |
| Breadcrumb | [Breadcrumb](https://ui.weblegko.ru/components/breadcrumb/) |
| Pagination | [Pagination](https://ui.weblegko.ru/components/pagination/) |
| Navigation Menu | [Navigation Menu](https://ui.weblegko.ru/components/navigation-menu/) |

### Feedback

| Компонент | Документация |
| --- | --- |
| Alert | [Alert](https://ui.weblegko.ru/components/alert/) |
| Progress | [Progress](https://ui.weblegko.ru/components/progress/) |
| Skeleton | [Skeleton](https://ui.weblegko.ru/components/skeleton/) |
| Spinner | [Spinner](https://ui.weblegko.ru/components/spinner/) |
| Sonner | [Sonner](https://ui.weblegko.ru/components/sonner/) |
| Toast | [Toast](https://ui.weblegko.ru/components/toast/) |

### Layout

| Компонент | Документация |
| --- | --- |
| Card | [Card](https://ui.weblegko.ru/components/card/) |
| Separator | [Separator](https://ui.weblegko.ru/components/separator/) |
| Aspect Ratio | [Aspect Ratio](https://ui.weblegko.ru/components/aspect-ratio/) |
| Scroll Area | [Scroll Area](https://ui.weblegko.ru/components/scroll-area/) |
| Resizable | [Resizable](https://ui.weblegko.ru/components/resizable/) |
| Carousel | [Carousel](https://ui.weblegko.ru/components/carousel/) |
| Empty | [Empty](https://ui.weblegko.ru/components/empty/) |
| Direction | [Direction](https://ui.weblegko.ru/components/direction/) |

### Data Display

| Компонент | Документация |
| --- | --- |
| Avatar | [Avatar](https://ui.weblegko.ru/components/avatar/) |
| Table | [Table](https://ui.weblegko.ru/components/table/) |
| Data Table | [Data Table](https://ui.weblegko.ru/components/data-table/) |
| Item | [Item](https://ui.weblegko.ru/components/item/) |
| Chart | [Chart](https://ui.weblegko.ru/components/chart/) |
| Code Block | [Code Block](https://ui.weblegko.ru/components/code-block/) |
| Typography | [Typography](https://ui.weblegko.ru/components/typography/) |

### Chat

| Компонент | Документация |
| --- | --- |
| Attachment | [Attachment](https://ui.weblegko.ru/components/attachment/) |
| Bubble | [Bubble](https://ui.weblegko.ru/components/bubble/) |
| Marker | [Marker](https://ui.weblegko.ru/components/marker/) |
| Message | [Message](https://ui.weblegko.ru/components/message/) |
| Message Scroller | [Message Scroller](https://ui.weblegko.ru/components/message-scroller/) |
| Trace | [Trace](https://ui.weblegko.ru/components/trace/) |

### Icons

| Компонент | Документация |
| --- | --- |
| Icon | [Icon](https://ui.weblegko.ru/components/icon/) |

## Production-сборка и deployment

Порядок сборки на сервере:

1. Установите Composer-зависимости темы без dev-пакетов:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

2. Установите npm-зависимости и соберите production-ассеты:

   ```bash
   npm ci
   npm run build
   ```

   Сборка должна идти после `composer install`: CSS и JS темы импортируют файлы из `vendor/weblegko/ui/`.

3. Прогрейте кеши Acorn и при необходимости соберите манифест иконок:

   ```bash
   wp acorn optimize
   wp acorn icons:cache
   ```

4. Отключите debug-режим (`WP_ENV=production`, `app.debug = false`), чтобы диагностические комментарии иконок не попадали в разметку.

Перед обновлением или после изменений пакета очистите кеши:

```bash
wp acorn optimize:clear
wp acorn view:clear
wp acorn config:clear
wp acorn icons:clear
```

При обновлении пакета из VCS/Packagist:

```bash
composer update weblegko/ui
npm run build
wp acorn optimize:clear
wp acorn package:discover
wp acorn view:clear
```

Текущее ограничение: path repository с абсолютным путём непригоден для production-сервера. Нормальный `composer install` в production станет возможен после публикации пакета в VCS или Packagist. Пакет не содержит собственных собранных CSS/JS, поэтому на сервере нужна сборка Vite или заранее собранные ассеты темы.

## Ограничения и известные особенности

- Пакет не опубликован на Packagist; сейчас доступна только установка через path repository или локальный VCS.
- Правообладатель в `LICENSE` указан как `Weblegko` (согласованное название проекта); перед публикацией владельцу проекта нужно подтвердить правообладание. `authors`, `homepage` и `support` в `composer.json` не заполнены, потому что контакты и URL не подтверждены.
- Публичный URL документации ещё не развёрнут: ссылки на компоненты в README указывают на целевой адрес `https://ui.weblegko.ru` и начнут работать после публикации документации.
- Нет поддержки Laravel. Пакет рассчитан на WordPress + Sage 11 + Acorn 6.
- Нет `asChild`: для ссылок используйте `href`/`as="a"` у Button и Badge, для остальных компонентов стилизуйте ссылку вручную.
- Alpine.js предоставляет тема. Пакет не импортирует и не запускает Alpine; без вызова `install(Alpine)` интерактивные компоненты не работают.
- Нет compiled-ассетов и asset publishing: нужны Vite, Tailwind CSS 4 и Alpine.js в теме.
- Сборка ассетов требует, чтобы Composer-зависимости были установлены до `npm run build`.
- `switch` и `empty` зарезервированы в PHP, поэтому используются классы `SwitchControl` и `EmptyState` и Blade-теги `x-ui::switch` и `x-ui::empty`.
- `icon.set` удалён из конфигурации; используется только `icon.prefix`, который должен совпадать с префиксом Lucide в `config/blade-lucide-icons.php`.
- При отсутствии иконки компонент в production возвращает пустую строку, а в debug — HTML-комментарий.
- Вложенные `<button>` внутри Dialog Trigger/Close и других кнопочных триггеров дают невалидный HTML и ломают клики.
- Компоненты не объявляют именованные слоты; структура задаётся подкомпонентами.
- Масштабирование root font-size и переключатель темы — примеры Playground, а не часть пакета.

## Тесты и разработка

В пакете есть минимальные тесты на Pest, которые не требуют Playground и Acorn-окружения WordPress. Они проверяют объединение Tailwind-классов, рендер компонентов через минимальную Blade-среду, пользовательские классы, Progress и Icon.

```bash
composer install
composer test
```

Проверка синтаксиса PHP:

```bash
find src config tests -name '*.php' -print0 | xargs -0 -n1 php -l
```

CI workflow `.github/workflows/tests.yml` запускает `composer validate --strict --no-check-publish`, установку зависимостей, PHP lint и Pest на PHP 8.4.
