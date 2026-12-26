# Changelog

Все заметные изменения пакета `weblegko/ui` описываются в этом файле.
Формат основан на [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/),
версии следуют [Semantic Versioning](https://semver.org/lang/ru/).

## [Unreleased] — 0.1.0 (подготовка к первому релизу)

Статус: **unreleased**. Запись подготовлена до создания Git-тега `v0.1.0`.

### Added

- Первый публичный состав пакета: Blade-компоненты `Weblegko\UI\Components`, шаблоны `resources/views/components`, исходные CSS и JavaScript-модули Alpine.
- Сервис-провайдер `Weblegko\UI\WeblegkoServiceProvider` с автообнаружением через Acorn (`extra.acorn.providers`).
- Публикация конфигурации по тегу `weblegko-ui-config`.
- Компонент `x-ui::icon` на базе `blade-ui-kit/blade-icons` и набора Lucide.
- Объединение Tailwind-классов через `tales-from-a-dev/tailwind-merge-php`.
- Светлая и тёмная палитры, CSS-переменные темы и адаптация 1px-размеров под rem.
- Самостоятельная документация пакета: `README.md`, `LICENSE`, `.gitattributes`.
- Минимальные тесты пакета на Pest и CI workflow для PHP lint и тестов.

### Changed

- Из `config/weblegko-ui.php` удалён неиспользуемый ключ `icon.set`. Префикс иконок задаётся только ключом `icon.prefix` и должен совпадать с префиксом набора Lucide в `config/blade-lucide-icons.php`.
- `composer.json` приведён к публичному виду: убраны root-only поля `minimum-stability` и `prefer-stable`, добавлены `require-dev` и `autoload-dev`.
- Зависимость `illuminate/support` и `illuminate/view` сужена до `^13.0`: все версии Acorn 6 требуют Illuminate 13, ветка 12 не используется в поддерживаемом стеке.

### Known limitations

- Пакет пока не опубликован на Packagist и не имеет публичного Git-репозитория и тегов.
- Правообладатель в `LICENSE` указан как `Weblegko` (согласованное название проекта). Перед публикацией владельцу проекта нужно подтвердить правообладание и при необходимости заменить значение на юридическое имя/компанию.
- В `composer.json` не указаны `authors`, `homepage` и `support`: контакты и URL должны быть подтверждены владельцем проекта.
- Пакет не поддерживает Laravel и не предоставляет `asChild`.
- Пакет поставляет исходные CSS/JS и не содержит собранных production-ассетов или asset publishing pipeline.
