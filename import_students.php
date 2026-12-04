<?php
require_once __DIR__ . '/config/database.php';

$rows = json_decode(file_get_contents(__DIR__ . '/students_25.json'), true);

if (!is_array($rows)) {
    exit("The JSON file is invalid.\n");
}

if ((int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn() > 0) {
    exit("The students table is not empty. Import cancelled.\n");
}

$stmt = $pdo->prepare(
    'INSERT INTO students (first_name, middle_initial, last_name, program, year_level)
     VALUES (:first_name, :middle_initial, :last_name, :program, :year_level)'
);

$pdo->beginTransaction();
try {
    foreach ($rows as $row) {
        $stmt->execute([
            'first_name'     => trim($row['first_name']),
            'middle_initial' => ($row['middle_initial'] ?? '') === '' ? null : $row['middle_initial'],
            'last_name'      => trim($row['last_name']),
            'program'        => $row['program'],
            'year_level'     => (int)$row['year_level'],
        ]);
    }
    $pdo->commit();
    echo 'Imported ' . count($rows) . " student records.\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}