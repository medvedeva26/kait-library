# Итоги производственной практики ПП.03

Медведева Александра Андреевна, ИСПО332. Проект — [Библиотека КАИТ](https://github.com/medvedeva26/kait-library). Версия приложения и хука для демонстрации — [37d4856](https://github.com/medvedeva26/kait-library/commit/37d4856). После этой версии добавляла протоколы и отчёт.

| Модуль | Результат | Доказательство | PR |
|---|---|---|---|
| М01 | Паспорт библиотеки, стек и история Git | [passport.md](../m01/passport.md) | [№1](https://github.com/medvedeva26/kait-library/pull/1) |
| М02 | Диаграммы потоков и путь двух запросов: поиск книги и отзыв | [trace.md](../m02/trace.md) | [№2](https://github.com/medvedeva26/kait-library/pull/2) |
| М03 | Разделила метод выдачи в двух IDE. Четыре проверки сохранили результат | [metrics.md](../m03/metrics.md) | [№3](https://github.com/medvedeva26/kait-library/pull/3) |
| М04 | Перенесла настройки редакторов, сверила форматирование трёх PHP-файлов | [README.md](../m04/README.md) | [№4](https://github.com/medvedeva26/kait-library/pull/4) |
| М05 | Сравнила три офисных пакета на отчёте и CSV. Выбрала ONLYOFFICE | [comparison.md](../m05/comparison.md) | [№5](https://github.com/medvedeva26/kait-library/pull/5) |
| М06 | Проверила библиотеку в Chrome, Edge и Firefox. Для отладки выбрала Edge | [compat-matrix.md](../m06/compat-matrix.md) | [№6](https://github.com/medvedeva26/kait-library/pull/6) |
| М07 | Записала ошибку выдачи шестой книги. Для разбора кадров выбрала mpv.net | [video-standard.md](../m07/video-standard.md) | [№7](https://github.com/medvedeva26/kait-library/pull/7) |
| М08 | Построила схему возврата и проверила шесть случаев | [characterization.md](../m08/characterization.md) | [№8](https://github.com/medvedeva26/kait-library/pull/8) |
| М09 | Повторила возврат после рефакторинга. Записала ошибку подсветки в задачу №10 | [review.md](../m09/review.md) | [№9](https://github.com/medvedeva26/kait-library/pull/9) |
| М10 | Исправила подсветку. Для четырёх счётчиков кабинета остался один SQL-запрос | [fix-log.md](../m10/fix-log.md) | [№11](https://github.com/medvedeva26/kait-library/pull/11) |
| М11 | Настроила обязательную проверку PHP и проверила хук приёмника | [ci.md](../m11/ci.md) | [№12](https://github.com/medvedeva26/kait-library/pull/12) |
| М12 | Сверила штраф в списке и при возврате. Расхождение записала в задачу №14 | [defects.md](../m12/defects.md) | [№15](https://github.com/medvedeva26/kait-library/pull/15) |
| М13 | Проверила регистрацию в двух браузерах и коммит с ошибкой в индексе | [client-validation.md](../m13/client-validation.md) | [№16](https://github.com/medvedeva26/kait-library/pull/16) |

## Порядок демонстрации

1. Открыть [схему М08](../m08/flowchart.png). На исходном коде 96d91d3 в C02 книга возвращается в день срока, штраф 0 руб.
2. Показать [замечание М09](https://github.com/medvedeva26/kait-library/issues/10): библиотекарь видела красную строку уже в день срока. В М10 сравнила даты без времени. Запустить из корня `php practice/m10/due-date-test.php`: yesterday, today и tomorrow проходят.
3. Открыть [проверку регистрации](client-validation.md). В двух браузерах пять символов оставляют фокус в поле пароля, с шестью уходит POST и открывается каталог. На сервере тот же порог проверяет Validator.
4. Открыть [протокол pre-commit](hook-check.md) и показать случай с кодом 1. На диске скобка уже исправлена, в индексе ещё ошибка. После повторного git add коммит проходит. [CI из М11](../m11/ci.md) выполняет свою проверку на GitHub.

[Итоговый отчёт Word](ISPO332_Medvedeva_M13.docx). Индивидуальное задание и дневник подготовлены отдельным бланком для руководителя. Зачёт по расписанию — 07.12.2026.
