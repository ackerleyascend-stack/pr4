<?php
declare(strict_types=1);

class Triangle extends Shape
{
    public function __construct(private float $a, private float $b, private float $c)
    {
        if (min($a, $b, $c) <= 0 || $a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException('Такого треугольника не существует');
        }
    }

    public function area(): float
    {
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float { return $this->a + $this->b + $this->c; }
    public function getName(): string { return 'Треугольник'; }
}
