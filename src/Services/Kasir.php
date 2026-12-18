<?php

declare(strict_types=1);

namespace Pbo\Pertemuan13\Services;

use Pbo\Pertemuan13\Contracts\Diskon;

final class Kasir
{
    public function bayar(float $total, Diskon $diskon): float
    {
        return $diskon->hitung($total);
    }
}
