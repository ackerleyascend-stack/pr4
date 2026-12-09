<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

$user = new User('Иван', 'ivan@example.com');
$order = new Order($user, [new Product('Книга', 500), new Product('Ручка', 50)]);

echo $user->getInfo(), PHP_EOL;
echo 'Сумма заказа: ', $order->getTotal(), ' руб.', PHP_EOL;
