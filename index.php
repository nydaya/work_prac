<?php

/**
 * Генерация данных (50 000 товаров)
 */
function generateProducts(int $count): array {
    $products = [];
    for ($i = 0; $i < $count; $i++) {
        $products[] = [
            'id' => $i,
            'name' => 'Product_' . $i,
            'price' => rand(100, 10000)
        ];
    }
    return $products;
}

/**
 * МЕДЛЕННЫЙ ПОИСК
 */
function searchProductSlow($products, $searchId) {
    foreach ($products as $product) {
        if ($product['id'] == $searchId) {
            return $product;
        }
    }
    return null;
}

/**
 * БЫСТРЫЙ ПОИСК
 */
function searchProductFast($products, $searchId) {
    // превращаем массив в hash-map: id => product
    static $map = null;

    if ($map === null) {
        $map = [];
        foreach ($products as $product) {
            $map[$product['id']] = $product;
        }
    }

    return $map[$searchId] ?? null;
}

/**
 * БЕНЧМАРК ФУНКЦИЯ
 */
function runBenchmark(callable $func, $data, $searchId, $iterations = 100) {

    $start = microtime(true);

    for ($i = 0; $i < $iterations; $i++) {
        $func($data, $searchId);
    }

    $end = microtime(true);

    $total = $end - $start;

    return [
        'total_time_sec' => $total,
        'avg_time_ms' => ($total / $iterations) * 1000,
        'iterations' => $iterations
    ];
}

/**
 * ДАННЫЕ
 */
$products = generateProducts(50000);
$searchId = 45000;
$iterations = 500;

/**
 * ТЕСТЫ
 */
$slow = runBenchmark('searchProductSlow', $products, $searchId, $iterations);
$fast = runBenchmark('searchProductFast', $products, $searchId, $iterations);

/**
 * РЕЗУЛЬТАТЫ
 */
echo "=== РЕЗУЛЬТАТЫ БЕНЧМАРКА ($iterations итераций) ===\n\n";

echo "Тест: searchProductSlow\n";
echo "  Общее время: " . number_format($slow['total_time_sec'], 4) . " сек\n";
echo "  Среднее: " . number_format($slow['avg_time_ms'], 4) . " ms\n\n";

echo "Тест: searchProductFast\n";
echo "  Общее время: " . number_format($fast['total_time_sec'], 4) . " сек\n";
echo "  Среднее: " . number_format($fast['avg_time_ms'], 4) . " ms\n\n";

/**
 * УСКОРЕНИЕ
 */
$speedup = $slow['total_time_sec'] / $fast['total_time_sec'];

echo ">>> Ускорение: " . number_format($speedup, 2) . " раз\n";