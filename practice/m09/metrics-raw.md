## Метрики кода М09 до

Дата замера: 30.11.2026 03:23

### Строки кода

| Язык | Файлов | Код | Комментарии | Пустые |
|---|---|---|---|---|
| PHP | 26 | 1399 | 42 | 140 |
| JavaScript | 6 | 238 | 6 | 23 |
| CSS | 1 | 133 | 6 | 18 |
| SQL | 2 | 104 | 4 | 14 |
| XML | 2 | 39 | 6 | 5 |
| **Итого** | 37 | 1913 | 64 | 200 |

### Сложность

| Метрика | Значение |
|---|---|
| Функций | 96 |
| Средняя цикломатическая сложность | 2,29 |
| Максимальная сложность | 8 — `api` (public/assets/js/api.js:4) |
| Функций со сложностью > 10 | 0 |
| Функций длиннее 50 строк | 0 |


### Дополнительные проверки: М09 до

```text
PHP 8.4.6 (cli) (built: Apr  9 2025 09:45:15) (ZTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Zend Engine v4.4.6, Copyright (c) Zend Technologies

1.26.1

PHP_CodeSniffer version 4.0.4 (stable) by Squiz and PHPCSStandards

i/lf    w/lf    attr/text=auto eol=lf 	src/LoanService.php

No syntax errors detected in src/LoanService.php

'DOSKEY' is not recognized as an internal or external command,
operable program or batch file.
Time: 66ms; Memory: 8MB

================================================
  NLOC    CCN   token  PARAM  length  location
------------------------------------------------
      40      7    243      1      46 LoanService::issue@12-57@src/LoanService.php
      16      5     95      1      16 LoanService::checkCopy@59-74@src/LoanService.php
      27      5    145      1      30 LoanService::checkReaderLoans@76-105@src/LoanService.php
      22      5    103      1      23 LoanService::checkReservations@107-129@src/LoanService.php
      20      6    117      1      20 LoanService::dueDate@131-150@src/LoanService.php
      30      6    182      1      33 LoanService::returnBook@155-187@src/LoanService.php
      15      2     68      1      15 LoanService::reserve@189-203@src/LoanService.php
      12      1     12      0      12 LoanService::activeLoans@205-216@src/LoanService.php
      12      1     17      1      12 LoanService::userLoans@218-229@src/LoanService.php
1 file analyzed.
==============================================================
NLOC    Avg.NLOC  AvgCCN  Avg.token  function_cnt    file
--------------------------------------------------------------
    197      21.6     4.2      109.1         9     src/LoanService.php

===============================================================================================================
No thresholds exceeded (cyclomatic_complexity > 15 or length > 1000 or nloc > 1000000 or parameter_count > 100)
==========================================================================================
Total nloc   Avg.NLOC  AvgCCN  Avg.token   Fun Cnt  Warning cnt   Fun Rt   nloc Rt
------------------------------------------------------------------------------------------
       197      21.6     4.2      109.1        9            0      0.00    0.00
```
## Метрики кода М09 после

Дата замера: 30.11.2026 03:44

### Строки кода

| Язык | Файлов | Код | Комментарии | Пустые |
|---|---|---|---|---|
| PHP | 26 | 1404 | 42 | 141 |
| JavaScript | 6 | 238 | 6 | 23 |
| CSS | 1 | 133 | 6 | 18 |
| SQL | 2 | 104 | 4 | 14 |
| XML | 2 | 39 | 6 | 5 |
| **Итого** | 37 | 1918 | 64 | 201 |

### Сложность

| Метрика | Значение |
|---|---|
| Функций | 97 |
| Средняя цикломатическая сложность | 2,28 |
| Максимальная сложность | 8 — `api` (public/assets/js/api.js:4) |
| Функций со сложностью > 10 | 0 |
| Функций длиннее 50 строк | 0 |


### Дополнительные проверки: М09 после

```text
PHP 8.4.6 (cli) (built: Apr  9 2025 09:45:15) (ZTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Zend Engine v4.4.6, Copyright (c) Zend Technologies

1.26.1

PHP_CodeSniffer version 4.0.4 (stable) by Squiz and PHPCSStandards

i/lf    w/lf    attr/text=auto eol=lf 	src/LoanService.php

No syntax errors detected in src/LoanService.php

'DOSKEY' is not recognized as an internal or external command,
operable program or batch file.
Time: 65ms; Memory: 8MB

================================================
  NLOC    CCN   token  PARAM  length  location
------------------------------------------------
      40      7    243      1      46 LoanService::issue@12-57@src/LoanService.php
      16      5     95      1      16 LoanService::checkCopy@59-74@src/LoanService.php
      27      5    145      1      30 LoanService::checkReaderLoans@76-105@src/LoanService.php
      22      5    103      1      23 LoanService::checkReservations@107-129@src/LoanService.php
      20      6    117      1      20 LoanService::dueDate@131-150@src/LoanService.php
      24      4    141      1      27 LoanService::returnBook@155-181@src/LoanService.php
      11      3     62      1      11 LoanService::calculateFine@183-193@src/LoanService.php
      15      2     68      1      15 LoanService::reserve@195-209@src/LoanService.php
      12      1     12      0      12 LoanService::activeLoans@211-222@src/LoanService.php
      12      1     17      1      12 LoanService::userLoans@224-235@src/LoanService.php
1 file analyzed.
==============================================================
NLOC    Avg.NLOC  AvgCCN  Avg.token  function_cnt    file
--------------------------------------------------------------
    202      19.9     3.9      100.3        10     src/LoanService.php

===============================================================================================================
No thresholds exceeded (cyclomatic_complexity > 15 or length > 1000 or nloc > 1000000 or parameter_count > 100)
==========================================================================================
Total nloc   Avg.NLOC  AvgCCN  Avg.token   Fun Cnt  Warning cnt   Fun Rt   nloc Rt
------------------------------------------------------------------------------------------
       202      19.9     3.9      100.3       10            0      0.00    0.00
```
