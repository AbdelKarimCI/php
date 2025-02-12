<?php

namespace App\ValueObjects;

/**
 * Lightweight helper using PHP 8.4 property hooks to ensure amounts are always rounded.
 */
class Money
{
    private float $storage = 0.0;

    public function __construct(float $amount = 0.0)
    {
        $this->amount = $amount;
    }

    public float $amount {
        get => round($this->storage, 2);
        set => $this->storage = round((float) $value, 2);
    }

    public function add(float $value): self
    {
        $this->amount += $value;

        return $this;
    }

    public function value(): float
    {
        return $this->amount;
    }
}
