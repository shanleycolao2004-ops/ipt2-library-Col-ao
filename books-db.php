<?php
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', '', 'ipt2');
if ($conn->connect_error) {
 http_response_code(500); echo json_encode(['error'=>'Database connection failed'], JSON_PRETTY_PRINT); exit;
}
$result = $conn->query('SELECT * FROM books');
if (!$result) {
 http_response_code(500); echo json_encode(['error'=>'Could not retrieve books'], JSON_PRETTY_PRINT); $conn->close(); exit;
}
$rows = $result->fetch_all(MYSQLI_ASSOC); $books = [];
foreach ($rows as $r) {
 $books[] = [
  'isbn'=>$r['isbn'],'title'=>$r['title'],'author'=>$r['author'],
  'year'=>(int)$r['year'],'copies'=>(int)$r['copies'],
  'available'=>((int)$r['available'] === 1),'subtitle'=>$r['subtitle'],
  'genres'=>array_map('trim', explode(',', $r['genres'])),
  'shelf'=>['floor'=>(int)$r['shelf_floor'],'section'=>$r['shelf_section']]
 ];
}
echo json_encode(['count'=>count($books),'books'=>$books], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
$conn->close();
