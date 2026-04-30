<?php

$_SERVER['DOCUMENT_ROOT'] ??= dirname(__DIR__);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Study\Currency\CurrencyTable;

if (!Loader::includeModule('study.currency')) {
    die("Module study.currency is not installed.\n");
}

$codes = ['USD', 'EUR', 'GBP', 'CNY', 'JPY'];
$now = time();
$inserted = 0;

for ($day = 0; $day < 60; $day++) {
    foreach ($codes as $code) {
        $result = CurrencyTable::add([
            'CODE' => $code,
            'DATE' => DateTime::createFromTimestamp($now - $day * 86400),
            'COURSE' => round(50 + mt_rand(0, 5000) / 100, 4),
        ]);
        if ($result->isSuccess()) {
            $inserted++;
        }
    }
}

echo "Inserted: {$inserted} rows\n";
