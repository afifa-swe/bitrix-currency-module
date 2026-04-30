<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'GROUPS' => [
        'BASE' => [
            'NAME' => Loc::getMessage('STUDY_CURRENCY_FILTER_GROUP_BASE'),
            'SORT' => 100,
        ],
    ],
    'PARAMETERS' => [
        'FILTER_NAME' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_FILTER_PARAM_FILTER_NAME'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'arrFilter',
        ],
        'FORM_ACTION' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_FILTER_PARAM_FORM_ACTION'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'FIELDS' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_FILTER_PARAM_FIELDS'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => [
                'CODE' => Loc::getMessage('STUDY_CURRENCY_FILTER_FIELD_CODE'),
                'DATE' => Loc::getMessage('STUDY_CURRENCY_FILTER_FIELD_DATE'),
                'COURSE' => Loc::getMessage('STUDY_CURRENCY_FILTER_FIELD_COURSE'),
            ],
            'DEFAULT' => ['CODE', 'DATE', 'COURSE'],
        ],
        'CACHE_TIME' => ['DEFAULT' => 0],
    ],
];
