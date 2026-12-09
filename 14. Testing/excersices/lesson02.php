<?php
declare(strict_types=1);

function acceptsGuests(int $guests, int $capacity): bool
{
    return $capacity > 0 && $guests > 0 && $guests <= $capacity;
}

var_dump(acceptsGuests(2, 3)); // true
var_dump(acceptsGuests(4, 3)); // false
var_dump(acceptsGuests(0, 3)); // false