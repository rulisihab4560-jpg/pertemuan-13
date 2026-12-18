<?php

declare(strict_types=1);

namespace Pbo\Pertemuan13\Contracts;

interface Diskon
{
    public function hitung(float $total): float;
}
