<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$data = dirname(__DIR__) . '/data';
$products = (new ProductRepository($data . '/products.json'))->all();
$categories = (new CategoryRepository($data . '/categories.json'))->all();
$cases = fopen($data . '/catalog_cases.csv', 'rb');
if ($cases === false) { fwrite(STDERR, "Не удалось открыть catalog_cases.csv\n"); exit(1); }
$header = fgetcsv($cases, 0, ';', '"', '');
if ($header !== false && isset($header[0])) {
    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
}
$passed = 0;
while (($row = fgetcsv($cases, 0, ';', '"', '')) !== false) {
    if (count($row) < 4) continue;
    $case = array_combine($header, $row);
    $category = trim((string) $case['category']);
    $expectedMin = (int) $case['expected_min'];
    $filtered = array_values(array_filter($products, static fn ($p) => $category === '' || $p->categoryId === (int) $category));
    $actual = count($filtered);
    $ok = $actual >= $expectedMin && ($case['case'] !== 'unknown' || $actual === 0);
    printf("%s: %s (получено %d, ожидалось %s%d)\n", $case['case'], $ok ? 'OK' : 'FAIL', $actual, $case['case'] === 'unknown' ? 'ровно ' : 'минимум ', $expectedMin);
    if ($ok) $passed++;
}
fclose($cases);
printf("Итого: %d/3 сценариев пройдено\n", $passed);
exit($passed === 3 ? 0 : 1);
