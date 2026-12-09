<?php
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
if (!is_array($data) || !isset($data['books']) || !is_array($data['books'])) {
    die('Invalid JSON: ' . htmlspecialchars(json_last_error_msg(), ENT_QUOTES, 'UTF-8'));
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$totalCopies = 0; $availableBooks = 0;
foreach ($data['books'] as $b) {
    $totalCopies += (int)$b['copies'];
    if ($b['available'] === true) $availableBooks++;
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>SLCB Library Catalog</title>
<style>body{font-family:Arial;margin:30px;background:#f5f7fa}table{width:100%;border-collapse:collapse;background:white}th,td{border:1px solid #ccc;padding:10px;text-align:left}th{background:#174b73;color:white}tr:nth-child(even){background:#eef3f8}small{display:block;color:#555}</style>
</head><body><h1><?= h($data['library'] ?? 'SLCB Library') ?> - Book Catalog</h1>
<table><tr><th>Title</th><th>Author</th><th>Year</th><th>Genres</th><th>Shelf</th><th>Status</th></tr>
<?php foreach ($data['books'] as $b): ?><tr>
<td><?= h($b['title']) ?><?php if (($b['subtitle'] ?? null) !== null): ?><small><?= h($b['subtitle']) ?></small><?php endif; ?></td>
<td><?= h($b['author']) ?></td><td><?= h($b['year']) ?></td><td><?= h(implode(', ', $b['genres'])) ?></td>
<td><?= h('Floor '.$b['shelf']['floor'].' · '.$b['shelf']['section']) ?></td><td><?= $b['available'] ? 'Available' : 'Borrowed' ?></td>
</tr><?php endforeach; ?></table>
<p>Total copies: <?= h($totalCopies) ?></p><p>Available books (titles): <?= h($availableBooks) ?></p></body></html>
