<?php

require __DIR__ . '/../../src/helpers.php';
require __DIR__ . '/../../config/config.php';

$stats = ['books' => 1, 'copies' => 1, 'readers' => 1, 'active_loans' => 1];
$cases = ['yesterday' => true, 'today' => false, 'tomorrow' => false];
$failed = 0;

foreach ($cases as $day => $expected) {
    $loans = [[
        'id' => 1, 'full_name' => 'Тестовый читатель', 'email' => 'reader@example.test',
        'title' => 'Изучаем SQL', 'inventory_number' => 'INV-0002',
        'issued_at' => date('Y-m-d', strtotime('-14 days')),
        'due_at' => date('Y-m-d', strtotime($day)),
    ]];
    ob_start();
    require __DIR__ . '/../../templates/librarian.php';
    $html = ob_get_clean();
    $highlighted = str_contains($html, 'class="row-late"');
    if ($highlighted === $expected) {
        echo "PASS $day\n";
    } else {
        echo "FAIL $day\n";
        $failed++;
    }
}

exit($failed);
