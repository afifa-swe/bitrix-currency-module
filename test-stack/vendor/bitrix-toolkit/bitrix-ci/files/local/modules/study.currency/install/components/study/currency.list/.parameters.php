<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$columns = [
    'ID' => Loc::getMessage('STUDY_CURRENCY_FIELD_ID'),
    'CODE' => Loc::getMessage('STUDY_CURRENCY_FIELD_CODE'),
    'DATE' => Loc::getMessage('STUDY_CURRENCY_FIELD_DATE'),
    'COURSE' => Loc::getMessage('STUDY_CURRENCY_FIELD_COURSE'),
];

$arComponentParameters = [
    'GROUPS' => [
        'BASE' => [
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_GROUP_BASE'),
            'SORT' => 100,
        ],
        'PAGINATION' => [
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_GROUP_PAGINATION'),
            'SORT' => 200,
        ],
        'FILTER' => [
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_GROUP_FILTER'),
            'SORT' => 300,
        ],
    ],
    'PARAMETERS' => [
        'COLUMNS' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_COLUMNS'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $columns,
            'DEFAULT' => ['ID', 'CODE', 'DATE', 'COURSE'],
            'REFRESH' => 'N',
        ],
        'SORT_BY' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_SORT_BY'),
            'TYPE' => 'LIST',
            'VALUES' => $columns,
            'DEFAULT' => 'DATE',
            'ADDITIONAL_VALUES' => 'N',
        ],
        'SORT_ORDER' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_SORT_ORDER'),
            'TYPE' => 'LIST',
            'VALUES' => ['ASC' => 'ASC', 'DESC' => 'DESC'],
            'DEFAULT' => 'DESC',
        ],
        'DATE_FORMAT' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_DATE_FORMAT'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'd.m.Y H:i',
        ],
        'COURSE_PRECISION' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_COURSE_PRECISION'),
            'TYPE' => 'STRING',
            'DEFAULT' => '4',
        ],

        'PAGE_SIZE' => [
            'PARENT' => 'PAGINATION',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_PAGE_SIZE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '10',
        ],
        'SHOW_PAGINATION' => [
            'PARENT' => 'PAGINATION',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_SHOW_PAGINATION'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        'NAV_ID' => [
            'PARENT' => 'PAGINATION',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_NAV_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'study-currency',
        ],

        'FILTER_NAME' => [
            'PARENT' => 'FILTER',
            'NAME' => Loc::getMessage('STUDY_CURRENCY_LIST_PARAM_FILTER_NAME'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'arrFilter',
        ],

        'CACHE_TIME' => ['DEFAULT' => 0],
    ],
];
