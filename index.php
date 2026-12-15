<?php
require 'common.php';
pageStart('Дані про людей');
$url = 'http://127.0.0.1:8082/api.php?' . http_build_query(['user'=>'student','pass'=>'p@ssw0rd']);
try {
    $data = getData($url);
    $people = [];
    foreach ($data as $group => $records) {
        foreach ($records as $person) {
            $person->group = $group === 'students' ? 'Студенти' : 'Викладачі';
            $people[] = $person;
        }
    }
    echo '<p>Дані отримано з локального REST API методом GET. Записів: '.count($people).'</p>';
    renderTable($people, ['name'=>'Ім’я','age'=>'Вік','city'=>'Місто','group'=>'Група']);
} catch (Throwable $e) { echo '<p class="error">'.h($e->getMessage()).'</p>'; }
?>
<p><a class="button" href="api.php?user=student&amp;pass=p%40ssw0rd">Переглянути JSON API</a></p>
<?php pageEnd(); ?>
