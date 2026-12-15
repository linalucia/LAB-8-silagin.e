<?php
require 'common.php';
pageStart('Результати анкет');
try {
    $answers = getData('http://127.0.0.1:8082/json.php');
    echo '<p>Дані отримано з json.php. Анкет: '.count($answers).'</p>';
    renderTable($answers, ['name'=>'Ім’я','email'=>'Email','language'=>'Мова','study'=>'Навчання','device'=>'Пристрій','date'=>'Дата']);
} catch (Throwable $e) { echo '<p class="error">'.h($e->getMessage()).'</p>'; }
?>
<p><a class="button" href="preview.php">Оновити таблицю</a></p>
<?php pageEnd(); ?>
