<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;
$APPLICATION->SetTitle('Курсы валют');
?>

<?php
$APPLICATION->IncludeComponent(
    'study:currency.filter',
    '.default',
    [
        'FILTER_NAME' => 'arrFilter',
        'FIELDS' => ['CODE', 'DATE', 'COURSE'],
    ]
);
?>

<?php
$APPLICATION->IncludeComponent(
    'study:currency.list',
    '.default',
    [
        'COLUMNS' => ['CODE', 'DATE', 'COURSE'],
        'SORT_BY' => 'DATE',
        'SORT_ORDER' => 'DESC',
        'PAGE_SIZE' => 10,
        'SHOW_PAGINATION' => 'Y',
        'NAV_ID' => 'study-currency',
        'FILTER_NAME' => 'arrFilter',
        'DATE_FORMAT' => 'd.m.Y H:i',
        'COURSE_PRECISION' => '4',
        'CACHE_TIME' => 0,
    ]
);
?>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
