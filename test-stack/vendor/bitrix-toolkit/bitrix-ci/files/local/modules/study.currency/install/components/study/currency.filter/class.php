<?php

use Bitrix\Main\Application;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Uri;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

class StudyCurrencyFilterComponent extends CBitrixComponent
{
    private const ALLOWED_FIELDS = ['CODE', 'DATE', 'COURSE'];

    public function onPrepareComponentParams($arParams): array
    {
        $filterName = (string)($arParams['FILTER_NAME'] ?? 'arrFilter');
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $filterName)) {
            $filterName = 'arrFilter';
        }

        $fields = $arParams['FIELDS'] ?? self::ALLOWED_FIELDS;
        if (!is_array($fields)) {
            $fields = [$fields];
        }
        $fields = array_values(array_intersect(self::ALLOWED_FIELDS, $fields));
        if (empty($fields)) {
            $fields = self::ALLOWED_FIELDS;
        }

        return [
            'FILTER_NAME' => $filterName,
            'FORM_ACTION' => (string)($arParams['FORM_ACTION'] ?? ''),
            'FIELDS' => $fields,
            'CACHE_TIME' => 0,
            'CACHE_TYPE' => 'N',
        ];
    }

    public function executeComponent(): void
    {
        $request = Application::getInstance()->getContext()->getRequest();
        $filterName = $this->arParams['FILTER_NAME'];

        $current = $request->get($filterName);
        if (!is_array($current)) {
            $current = [];
        }

        $GLOBALS[$filterName] = $current;

        $action = $this->arParams['FORM_ACTION'];
        if ($action === '') {
            $uri = new Uri($request->getRequestUri());
            $uri->deleteParams([$filterName]);
            foreach (array_keys($_GET) as $key) {
                if (is_string($key) && strpos($key, 'nav-') === 0) {
                    $uri->deleteParams([$key]);
                }
            }
            $action = $uri->getUri();
        }

        $this->arResult = [
            'FILTER_NAME' => $filterName,
            'FIELDS' => $this->arParams['FIELDS'],
            'FORM_ACTION' => $action,
            'VALUES' => [
                'CODE' => (string)($current['CODE'] ?? ''),
                'DATE_FROM' => (string)($current['DATE_FROM'] ?? ''),
                'DATE_TO' => (string)($current['DATE_TO'] ?? ''),
                'COURSE_FROM' => (string)($current['COURSE_FROM'] ?? ''),
                'COURSE_TO' => (string)($current['COURSE_TO'] ?? ''),
            ],
        ];

        $this->includeComponentTemplate();
    }
}
