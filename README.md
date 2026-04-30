# study.currency

Модуль 1С-Битрикс: ORM-сущность курсов валют + два компонента (`study:currency.filter`, `study:currency.list`).

## Требования

- 1С-Битрикс «Управление сайтом» 24.x (Старт и выше)
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.3+

## Установка

1. Скопировать модуль в `local/modules` или `bitrix/modules`:

   ```bash
   cp -r local/modules/study.currency  /path/to/bitrix/local/modules/
   ```

2. Админка → Marketplace → Установленные решения (`/bitrix/admin/partner_modules.php`) →
   найти «Курсы валют» → «Установить».

После установки появляются:
- таблица `study_currency` (`ID`, `CODE`, `DATE`, `COURSE`) с индексами по `CODE` и `DATE`;
- компоненты `study:currency.list` и `study:currency.filter` в `local/components/study/`.

## Удаление

Админка → Marketplace → «Удалить» напротив модуля.
Удаляются: таблица `study_currency`, компоненты из `local/components/study/`, запись в `b_module`.

## Тестовые данные

```bash
php -f examples/seed.php
```

Скрипт вставит 300 строк (5 валют × 60 дней).

## Подключение на странице

`examples/currency-page.php` — рабочий пример. Скопировать в корень сайта:

```php
<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
$APPLICATION->SetTitle('Курсы валют');

$APPLICATION->IncludeComponent('study:currency.filter', '.default', [
    'FILTER_NAME' => 'arrFilter',
    'FIELDS'      => ['CODE', 'DATE', 'COURSE'],
]);

$APPLICATION->IncludeComponent('study:currency.list', '.default', [
    'COLUMNS'          => ['CODE', 'DATE', 'COURSE'],
    'SORT_BY'          => 'DATE',
    'SORT_ORDER'       => 'DESC',
    'PAGE_SIZE'        => 10,
    'SHOW_PAGINATION'  => 'Y',
    'NAV_ID'           => 'study-currency',
    'FILTER_NAME'      => 'arrFilter',
    'DATE_FORMAT'      => 'd.m.Y H:i',
    'COURSE_PRECISION' => '4',
]);

require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
```

`FILTER_NAME` должен совпадать у обоих компонентов: фильтр кладёт значения
в `$GLOBALS[$FILTER_NAME]`, список читает их оттуда.

## Параметры компонентов

### `study:currency.list`

| Параметр | По умолчанию | Описание |
|---|---|---|
| `COLUMNS` | `[ID, CODE, DATE, COURSE]` | Колонки для вывода (мульти-выбор) |
| `SORT_BY` | `DATE` | Поле сортировки |
| `SORT_ORDER` | `DESC` | `ASC` / `DESC` |
| `PAGE_SIZE` | `10` | Записей на страницу |
| `SHOW_PAGINATION` | `Y` | Показывать постраничную навигацию |
| `NAV_ID` | `study-currency` | ID для `Bitrix\Main\UI\PageNavigation` |
| `FILTER_NAME` | `arrFilter` | Имя массива с фильтром |
| `DATE_FORMAT` | `d.m.Y H:i` | Формат даты (`DateTime::format`) |
| `COURSE_PRECISION` | `4` | Знаков после запятой у курса |

### `study:currency.filter`

| Параметр | По умолчанию | Описание |
|---|---|---|
| `FILTER_NAME` | `arrFilter` | Имя массива с фильтром (должно совпадать со списком) |
| `FORM_ACTION` | `''` | URL для submit; пусто — текущая страница без фильтра и пагинации |
| `FIELDS` | `[CODE, DATE, COURSE]` | Какие поля показывать в форме |

Имена полей формы (внутри `arrFilter[...]`):
`CODE`, `DATE_FROM`, `DATE_TO`, `COURSE_FROM`, `COURSE_TO`.
