<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('STUDY_CURRENCY_FILTER_NAME'),
    'DESCRIPTION' => Loc::getMessage('STUDY_CURRENCY_FILTER_DESCRIPTION'),
    'SORT' => 10,
    'CACHE_PATH' => 'N',
    'PATH' => [
        'ID' => 'study',
        'NAME' => Loc::getMessage('STUDY_CURRENCY_GROUP'),
        'CHILD' => [
            'ID' => 'currency',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_SECTION'),
        ],
    ],
];
