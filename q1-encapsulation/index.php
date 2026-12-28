<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22437080', '  Agyapong Kelvin Agyei  ');
echo "Record: {$record->studentId}, {$record->getName()}" . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

echo PHP_EOL . '-- Adding scores --' . PHP_EOL;
show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223, 44', $record->addScore('MATH 223', 44));
show('DCIT 205, 120 (above 100)', $record->addScore('DCIT 205', 120));
show('DCIT 205, -5 (below 0)', $record->addScore('DCIT 205', -5));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 60 (bad format)', $record->addScore('dcit201', 60));

echo PHP_EOL . '-- Results --' . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

echo PHP_EOL . '-- Cases that should fail --' . PHP_EOL;
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo 'Short ID: ' . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . PHP_EOL;
}
