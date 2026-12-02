# Практическая работа №8 — модели каталога MVC
Продолжение ПР7 в отдельной ветке `pr08` (архив содержит готовый снимок проекта). PHP 8.1+, без Composer и базы данных.

## Запуск
```bash
php -S localhost:8008 -t public
```
Открыть http://localhost:8008/catalog. Тесты: `php tests/check.php` (сервер не нужен).

## Структура
- public — точка входа, CSS, логотип;
- src/Core — Router и View;
- src/Controller — контроллеры;
- src/Model — Product, Category, Page;
- src/Repository — ProductRepository, читает JSON и создаёт объекты;
- views — HTML-шаблоны;
- data — оригинальные данные ПР8 и данные страниц ПР7;
- tests — проверка сценариев из catalog_cases.csv.

## Схема
Браузер → index.php → Router → CatalogController → ProductRepository → JSON → модели Product/Category → CatalogController → View → HTML.
Контроллер получает репозиторий в конструкторе. View не открывает файлы. Namespace App и spl_autoload_register загружают классы автоматически.

## Проверка
| Адрес | Результат |
|---|---|
| / | Главная |
| /catalog | 24 товара |
| /catalog?category=1&sort=price | 6 книг, по возрастанию цены |
| /catalog?category=99&sort=name | Пустой список, 200 |
| /product/1 | Карточка товара |
| /product/999 | 404 |
| /about | О магазине |
| /missing | 404 |

CSV задаёт минимальные количества: all ≥20, books ≥4, unknown =0. Сортировка name естественная, price по возрастанию, price_desc по убыванию. Валюта отображается в рублях как в ПР7, исходные значения не изменены. Дополнительное свойство модели — остаток stock. JSON остаётся файловым источником; при расширении можно заменить его базой данных.
