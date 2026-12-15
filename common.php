<?php
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function getData($url) {
    $raw = @file_get_contents($url, false, stream_context_create(['http'=>['timeout'=>5]]));
    if ($raw === false) throw new RuntimeException('Не вдалося отримати дані. Перевірте запуск сервера на порту 8082.');
    return json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
}
function pageStart($title) { ?>
<!DOCTYPE html><html lang="uk"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?></title><link rel="stylesheet" href="style.css"></head><body><main><nav><a href="index.php">Основне завдання</a><a href="preview.php">Анкети</a><a href="json.php">JSON анкет</a><a href="survey.php">Заповнити анкету</a></nav><p class="tag">ЛАБОРАТОРНА №8 · REST API</p><h1><?= h($title) ?></h1>
<?php }
function pageEnd() { echo '</main></body></html>'; }
function renderTable($rows, $columns) { ?>
<div class="table-wrap"><table><thead><tr><?php foreach ($columns as $label): ?><th><?= h($label) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><?php foreach ($columns as $key=>$label): ?><td><?= h($row->$key ?? '') ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div><?php if (!$rows) echo '<p>Записів немає.</p>'; }
