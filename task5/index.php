<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Book;
use App\Electronics;
use App\Product;

$catalog = [
    new Book('PHP для начинающих', 800),
    new Book('Чистый код', 1200),
    new Electronics('Наушники', 4200, 5),
    new Electronics('Клавиатура', 3000, 10),
];

$sum = 0;
foreach ($catalog as $product) {
    echo $product->getInfo(), PHP_EOL;
    $sum += $product->getFinalPrice();
}
printf("Сумма по каталогу: %.2f\n", $sum);
echo 'Создано товаров: ', Product::getCount(), PHP_EOL;
