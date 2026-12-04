<?php

declare(strict_types=1);

// Run with: php tests/contact_test.php

require __DIR__ . '/../src/contact.php';

$valid = ['name' => 'Ayesha Khan', 'email' => 'ayesha@example.com', 'message' => 'I would like a demo.'];

// Each test: description, form values, fields that should have an error
$tests = [
    ['valid input is accepted', $valid, []],
    ['empty name is rejected', ['name' => ''] + $valid, ['name']],
    ['name with only spaces is rejected', ['name' => '   '] + $valid, ['name']],
    ['empty email is rejected', ['email' => ''] + $valid, ['email']],
    ['invalid email is rejected', ['email' => 'ayesha@'] + $valid, ['email']],
    ['empty message is rejected', ['message' => ''] + $valid, ['message']],
    ['missing fields are all rejected', [], ['name', 'email', 'message']],
];

$failed = 0;

foreach ($tests as [$description, $input, $expected]) {
    $actual = array_keys(validateContact($input));

    if ($actual === $expected) {
        echo "PASS  $description\n";
        continue;
    }

    $failed++;
    echo "FAIL  $description\n";
    echo '      expected errors: [' . implode(', ', $expected) . '], got: [' . implode(', ', $actual) . "]\n";
}

echo "\n" . (count($tests) - $failed) . ' of ' . count($tests) . " tests passed\n";

exit($failed === 0 ? 0 : 1);
