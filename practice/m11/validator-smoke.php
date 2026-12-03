<?php

require __DIR__ . '/../../src/Validator.php';

$cases = [
    ['valid', 'reader@example.test', false],
    ['empty', '', false],
    ['invalid format', 'reader', true],
];
$failed = 0;

foreach ($cases as [$name, $email, $expectedError]) {
    $validator = new Validator(['email' => $email]);
    $validator->required('email')->email('email');
    if ($validator->fails() === $expectedError) {
        echo "PASS $name\n";
    } else {
        echo "FAIL $name\n";
        $failed++;
    }
}

exit($failed);
