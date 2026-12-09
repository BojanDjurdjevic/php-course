<?php

declare(strict_types=1);

function bookingTotalCents(int $price, int $nights): int
{
    if($price < 1 || $nights < 1) {
        throw new InvalidArgumentException('Positive values required.');
    }

    if($price > intdiv(PHP_INT_MAX, $nights)) {
        throw new OverflowException('Total is too large.');
    }

    return $price * $nights;
}

$actual = bookingTotalCents(PHP_INT_MAX, 2);

if($actual !== 22500) {
    fwrite(STDERR, "FAIL: expected 22500, got $actual\n");
    exit(1);
}

echo "PASS\n";