# М11. Проверка на сервере

Начала с `b756e67` после М10. В [реестре М02](../m02/input-points.md) у регистрации указана проверка обязательного email. В обработчике `public/index.php:43–45` есть required('email'). Метод email() здесь не вызывается. У класса Validator проверка формата есть, поэтому отдельно проверила связку required('email')->email('email').

| Значение | Что ожидала от Validator | Вывод |
|---|---|---|
| reader@example.test | Принять | PASS valid |
| Пустая строка | Отклонить | PASS empty |
| reader | Отклонить | PASS invalid format |

Запуск из корня проекта: `php practice/m11/validator-smoke.php`. Код завершения 0. Тест не обращается к базе.

## GitHub Actions

При открытии и обновлении PR запускается PP03 PHP checks. Также проверяется push в main. Сначала php -l проверяет PHP-файлы в src, public, config и templates. Затем запускается тот же тест валидатора.

| Ветка, версия | Результат | Причина |
|---|---|---|
| practice/m11, `140c93b` | [Успешно](https://github.com/medvedeva26/kait-library/actions/runs/47206477133) | Все три случая прошли |
| practice/m11-ci-demo, `da28948` | [Ошибка](https://github.com/medvedeva26/kait-library/actions/runs/47206586872) | У пустого адреса специально указала неверное ожидание. Шаг Check Validator contract завершился с кодом 1 |
| practice/m11-ci-demo, `f916b07` | [Успешно](https://github.com/medvedeva26/kait-library/actions/runs/47206766705) | Вернула ожидаемый отказ для пустого поля, тест прошёл |

[Учебный PR №13](https://github.com/medvedeva26/kait-library/pull/13) закрыт после проверки. [Основной PR №12](https://github.com/medvedeva26/kait-library/pull/12).

## Доступ к main

| Участник | Права в этом репозитории |
|---|---|
| medvedeva26, admin | Управляет доступом и правилами, может сливать PR после проверки |
| AlexandrAndreevichB, write | Может отправить ветку, оставить ревью и слить PR после проверки |
| Пользователь с доступом на чтение | Может оставить замечания в открытом PR. Для слияния нужны права записи |

После первого зелёного прогона включила правило main: изменение через PR, обязательная проверка PP03 PHP checks, число обязательных одобрений — 0. Правило действует и для администратора. [Настройки веток](https://github.com/medvedeva26/kait-library/settings/branches).

## Хук в Git Bash

Создала отдельную рабочую копию work и пустой приёмник remote.git. Отправила начальный коммит в main. Затем скопировала pre-receive в remote.git/hooks/pre-receive, дала право на запуск (chmod +x) и создала в work ещё один пустой коммит.

| Команда из work | Код выхода | Что сохранил приёмник |
|---|---:|---|
| git push ../remote.git HEAD:refs/heads/practice/demo | 0 | practice/demo указывает на 1682fcc |
| git push ../remote.git HEAD:refs/heads/main | 1 | remote rejected, pre-receive hook declined. До и после main указывает на f3d22ad |

Для повтора нужен новый локальный bare-репозиторий. Установить хук после первого push в main и повторить обе команды с новым коммитом. Хук выполняет принимающий Git. В GitHub основную ветку защищает правило, а формат email приложение проверяет при вызове Validator.

