<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

\Bitrix\Main\Loader::registerAutoLoadClasses(
    'study.currency',
    [
        'Study\\Currency\\CurrencyTable' => 'lib/currencytable.php',
    ]
);
