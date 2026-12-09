<?php
header('Content-Type: application/json; charset=utf-8');
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
if (!is_array($data) || !isset($data['books'])) {
 http_response_code(500); echo json_encode(['error'=>'Invalid JSON: '.json_last_error_msg()], JSON_PRETTY_PRINT); exit;
}
$books = $data['books'];
if (isset($_GET['genre']) && $_GET['genre'] !== '') {
 $genre = (string)$_GET['genre'];
 $books = array_filter($books, fn($b) => in_array($genre, $b['genres'], true));
}
if (isset($_GET['available']) && $_GET['available'] !== '') {
 $available = $_GET['available'] === 'true';
 $books = array_filter($books, fn($b) => $b['available'] === $available);
}
$books = array_values($books);
echo json_encode(['count'=>count($books),'books'=>$books], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
