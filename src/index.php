<?php

declare(strict_types=1);

require_once __DIR__ . '/Contracts/Diskon.php';
require_once __DIR__ . '/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/Discounts/DiskonMember.php';
require_once __DIR__ . '/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/Services/Kasir.php';

use Pbo\Pertemuan13\Discounts\DiskonMember;
use Pbo\Pertemuan13\Discounts\DiskonPelajar;
use Pbo\Pertemuan13\Discounts\TanpaDiskon;
use Pbo\Pertemuan13\Services\Kasir;

$kasir = new Kasir();

$totalAwal = 100000.0;

echo 'DiskonPelajar: ' . number_format($kasir->bayar($totalAwal, new DiskonPelajar()), 0, ',', '.') . PHP_EOL;
echo 'DiskonMember : ' . number_format($kasir->bayar($totalAwal, new DiskonMember()), 0, ',', '.') . PHP_EOL;
echo 'TanpaDiskon  : ' . number_format($kasir->bayar($totalAwal, new TanpaDiskon()), 0, ',', '.') . PHP_EOL;
