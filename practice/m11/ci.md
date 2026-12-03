# М11. Проверка на сервере

Начала с `b756e67` после М10. В [реестре М02](../m02/input-points.md) у регистрации указана проверка обязательного email. В обработчике `public/index.php:43–45` есть required('email'). Метод email() здесь не вызывается. У класса Validator проверка формата есть, поэтому отдельно проверила связку required('email')->email('email').

| Значение | Что ожидала от Validator | Вывод |
|---|---|---|
| reader@example.test | Принять | PASS valid |
| Пустая строка | Отклонить | PASS empty |
| reader | Отклонить | PASS invalid format |

Запуск из корня проекта: `php practice/m11/validator-smoke.php`. Код завершения 0. Тест не обращается к базе.
