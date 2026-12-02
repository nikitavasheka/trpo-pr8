<?php
require_once __DIR__ . '/../src/autoload.php';
use App\Repository\ProductRepository;
$repo = new ProductRepository(__DIR__ . '/../data');
$handle = fopen(__DIR__ . '/../data/catalog_cases.csv', 'r');
fgetcsv($handle, 0, ';', '"', '');
$failed = 0;
while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
    [$case, $category, $sort, $minimum] = $row;
    $items = $repo->search($category, $sort);
    $count = count($items);
    $ok = (int)$minimum === 0 ? $count === 0 : $count >= (int)$minimum;
    if ($category !== '') foreach ($items as $p) $ok = $ok && (string)$p->categoryId === $category;
    for ($i=1; $i<$count; $i++) {
        $ok = $ok && ($sort === 'price' ? $items[$i-1]->price <= $items[$i]->price : strnatcmp($items[$i-1]->name, $items[$i]->name) <= 0);
    }
    echo ($ok ? 'OK: ' : 'FAIL: ') . "$case ($count)\n";
    if (!$ok) $failed++;
}
fclose($handle);
foreach ([1=>true, 999=>false] as $id=>$exists) {
    $ok = ($repo->find($id) !== null) === $exists;
    echo ($ok ? 'OK: ' : 'FAIL: ') . "product $id\n";
    if (!$ok) $failed++;
}
exit($failed ? 1 : 0);
