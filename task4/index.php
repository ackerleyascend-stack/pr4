<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

$staff = [
    new Manager('Анна', 90000),
    new Manager('Олег', 2000),
    new Developer('Иван', 120000, 3),
    new Developer('Мария', 80000, 1),
];

$total = 0;
foreach ($staff as $employee) {
    echo $employee->getInfo(), PHP_EOL;
    $total += $employee->getTotalPay();
}
echo "Всего выплат: $total", PHP_EOL;
echo 'Сотрудников: ', Employee::getEmployeeCount(), PHP_EOL;
