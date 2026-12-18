<?php

declare(strict_types=1);

namespace Pbo\Pertemuan13\Discounts;

use Pbo\Pertemuan13\Contracts\Diskon;

final class DiskonPelajar implements Diskon
{
    private const PERSEN_POTONGAN = 0.10;

    public function hitung(float $total): float
    {
        return $total * (1 - self::PERSEN_POTONGAN);
    }
}
