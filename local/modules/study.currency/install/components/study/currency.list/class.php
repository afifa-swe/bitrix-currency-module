<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\PageNavigation;
use Study\Currency\CurrencyTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

class StudyCurrencyListComponent extends CBitrixComponent
{
    private const ALLOWED_COLUMNS = ['ID', 'CODE', 'DATE', 'COURSE'];

    public function onPrepareComponentParams($arParams): array
    {
        $columns = $arParams['COLUMNS'] ?? self::ALLOWED_COLUMNS;
        if (!is_array($columns)) {
            $columns = [$columns];
        }
        $columns = array_values(array_intersect(self::ALLOWED_COLUMNS, $columns));
        if (empty($columns)) {
            $columns = self::ALLOWED_COLUMNS;
        }

        $sortBy = in_array($arParams['SORT_BY'] ?? '', self::ALLOWED_COLUMNS, true)
            ? $arParams['SORT_BY']
            : 'DATE';

        $sortOrder = strtoupper((string)($arParams['SORT_ORDER'] ?? '')) === 'ASC' ? 'ASC' : 'DESC';

        $pageSize = max(1, (int)($arParams['PAGE_SIZE'] ?? 10));

        $filterName = (string)($arParams['FILTER_NAME'] ?? 'arrFilter');
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $filterName)) {
            $filterName = 'arrFilter';
        }

        $navId = (string)($arParams['NAV_ID'] ?? 'study-currency');
        if ($navId === '') {
            $navId = 'study-currency';
        }

        return [
            'COLUMNS' => $columns,
            'SORT_BY' => $sortBy,
            'SORT_ORDER' => $sortOrder,
            'PAGE_SIZE' => $pageSize,
            'SHOW_PAGINATION' => ($arParams['SHOW_PAGINATION'] ?? 'Y') === 'Y',
            'NAV_ID' => $navId,
            'FILTER_NAME' => $filterName,
            'DATE_FORMAT' => (string)($arParams['DATE_FORMAT'] ?? 'd.m.Y H:i'),
            'COURSE_PRECISION' => max(0, (int)($arParams['COURSE_PRECISION'] ?? 4)),
            'CACHE_TIME' => isset($arParams['CACHE_TIME']) ? (int)$arParams['CACHE_TIME'] : 0,
            'CACHE_TYPE' => $arParams['CACHE_TYPE'] ?? 'A',
        ];
    }

    public function executeComponent(): void
    {
        try {
            if (!Loader::includeModule('study.currency')) {
                throw new \RuntimeException(Loc::getMessage('STUDY_CURRENCY_LIST_MODULE_NOT_INSTALLED'));
            }

            $filter = $this->buildFilter();
            $nav = $this->createNavigation();

            $rows = $this->fetchRows($filter, $nav);

            $this->arResult = [
                'COLUMNS' => $this->arParams['COLUMNS'],
                'COLUMN_TITLES' => [
                    'ID' => Loc::getMessage('STUDY_CURRENCY_FIELD_ID'),
                    'CODE' => Loc::getMessage('STUDY_CURRENCY_FIELD_CODE'),
                    'DATE' => Loc::getMessage('STUDY_CURRENCY_FIELD_DATE'),
                    'COURSE' => Loc::getMessage('STUDY_CURRENCY_FIELD_COURSE'),
                ],
                'ITEMS' => $rows,
                'NAV' => $nav,
                'TOTAL_COUNT' => $nav->getRecordCount(),
            ];

            $this->includeComponentTemplate();
        } catch (\Throwable $e) {
            ShowError($e->getMessage());
        }
    }

    private function buildFilter(): array
    {
        $filterName = $this->arParams['FILTER_NAME'];
        $raw = $GLOBALS[$filterName] ?? [];

        if (!is_array($raw)) {
            return [];
        }

        $filter = [];

        if (!empty($raw['CODE'])) {
            $code = strtoupper(trim((string)$raw['CODE']));
            if (preg_match('/^[A-Z0-9]{1,10}$/', $code)) {
                $filter['=CODE'] = $code;
            }
        }

        if (!empty($raw['DATE_FROM']) && ($from = $this->parseDate((string)$raw['DATE_FROM'])) !== null) {
            $filter['>=DATE'] = $from;
        }

        if (!empty($raw['DATE_TO']) && ($to = $this->parseDate((string)$raw['DATE_TO'])) !== null) {
            $filter['<=DATE'] = $to;
        }

        if (isset($raw['COURSE_FROM']) && $raw['COURSE_FROM'] !== '' && is_numeric($raw['COURSE_FROM'])) {
            $filter['>=COURSE'] = (float)$raw['COURSE_FROM'];
        }

        if (isset($raw['COURSE_TO']) && $raw['COURSE_TO'] !== '' && is_numeric($raw['COURSE_TO'])) {
            $filter['<=COURSE'] = (float)$raw['COURSE_TO'];
        }

        return $filter;
    }

    private function parseDate(string $value): ?DateTime
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $ts = strtotime($value);
        if ($ts === false) {
            return null;
        }
        return DateTime::createFromTimestamp($ts);
    }

    private function createNavigation(): PageNavigation
    {
        $nav = new PageNavigation($this->arParams['NAV_ID']);
        $nav->allowAllRecords(false)
            ->setPageSize($this->arParams['PAGE_SIZE'])
            ->initFromUri();
        return $nav;
    }

    private function fetchRows(array $filter, PageNavigation $nav): array
    {
        $select = array_values(array_unique(array_merge(['ID'], $this->arParams['COLUMNS'])));

        $result = CurrencyTable::getList([
            'select' => $select,
            'filter' => $filter,
            'order' => [$this->arParams['SORT_BY'] => $this->arParams['SORT_ORDER']],
            'limit' => $nav->getLimit(),
            'offset' => $nav->getOffset(),
            'count_total' => true,
        ]);

        $nav->setRecordCount($result->getCount());

        return $result->fetchAll();
    }
}
