<?php
header('Content-Type: application/json; charset=UTF-8');
if (($_GET['user'] ?? '') !== 'student' || ($_GET['pass'] ?? '') !== 'p@ssw0rd') {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}
echo file_get_contents(__DIR__ . '/people.json');
