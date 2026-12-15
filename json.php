<?php
header('Content-Type: application/json; charset=UTF-8');
$answers = [];
$fields = ['Ім’я'=>'name', "Ім'я"=>'name', 'Email'=>'email', 'Улюблена мова програмування'=>'language', 'Мова'=>'language', 'Як навчаюся'=>'study', 'Навчання'=>'study', 'Пристрій для навчання'=>'device', 'Пристрій'=>'device', 'Дата та час'=>'date', 'Дата'=>'date'];
foreach (glob(__DIR__.'/survey/*.txt') as $file) {
    $answer = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $parts = explode(':', $line, 2);
        if (count($parts) !== 2) continue;
        $label = trim($parts[0]);
        if (isset($fields[$label])) $answer[$fields[$label]] = trim($parts[1]);
    }
    if (isset($answer['name'], $answer['email'])) $answers[] = $answer;
}
echo json_encode($answers, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE);
