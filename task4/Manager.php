<?php
declare(strict_types=1);

class Manager extends Employee
{
    public function calculateBonus(): float
    {
        return max($this->salary * 0.2, self::MIN_BONUS);
    }
}
