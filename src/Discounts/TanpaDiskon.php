<?php

declare(strict_types=1);

namespace Pbo\Pertemuan13\Discounts;

use Pbo\Pertemuan13\Contracts\Diskon;

final class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}
