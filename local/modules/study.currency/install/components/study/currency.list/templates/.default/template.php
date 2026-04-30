<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\DateTime;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$nav = $arResult['NAV'];
$columns = $arResult['COLUMNS'];
$titles = $arResult['COLUMN_TITLES'];
?>

<div class="study-currency-list">
    <?php if (empty($arResult['ITEMS'])): ?>
        <p class="study-currency-list__empty"><?= Loc::getMessage('STUDY_CURRENCY_LIST_EMPTY') ?></p>
    <?php else: ?>
        <table class="study-currency-list__table">
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= htmlspecialcharsbx($titles[$col] ?? $col) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($arResult['ITEMS'] as $row): ?>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <td>
                                <?php $value = $row[$col] ?? ''; ?>
                                <?php if ($col === 'DATE' && $value instanceof DateTime): ?>
                                    <?= htmlspecialcharsbx($value->format($arParams['DATE_FORMAT'])) ?>
                                <?php elseif ($col === 'COURSE'): ?>
                                    <?= number_format((float)$value, $arParams['COURSE_PRECISION'], '.', ' ') ?>
                                <?php else: ?>
                                    <?= htmlspecialcharsbx((string)$value) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($arParams['SHOW_PAGINATION'] && $nav->getPageCount() > 1): ?>
            <?php
            $current = $nav->getCurrentPage();
            $total = $nav->getPageCount();
            $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
            $uri = new \Bitrix\Main\Web\Uri($request->getRequestUri());
            $navParam = 'nav-' . $arParams['NAV_ID'];

            $pageUrl = static function (int $page) use ($uri, $navParam): string {
                $u = clone $uri;
                $u->addParams([$navParam => 'page-' . $page]);
                return $u->getUri();
            };
            ?>
            <nav class="study-currency-list__nav" aria-label="<?= Loc::getMessage('STUDY_CURRENCY_LIST_NAV_LABEL') ?>">
                <?php if ($current > 1): ?>
                    <a class="study-currency-list__nav-link" href="<?= htmlspecialcharsbx($pageUrl($current - 1)) ?>">&laquo;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total; $i++): ?>
                    <?php if ($i === $current): ?>
                        <span class="study-currency-list__nav-link study-currency-list__nav-link--active"><?= $i ?></span>
                    <?php else: ?>
                        <a class="study-currency-list__nav-link" href="<?= htmlspecialcharsbx($pageUrl($i)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($current < $total): ?>
                    <a class="study-currency-list__nav-link" href="<?= htmlspecialcharsbx($pageUrl($current + 1)) ?>">&raquo;</a>
                <?php endif; ?>
            </nav>
            <p class="study-currency-list__nav-summary">
                <?= Loc::getMessage(
                    'STUDY_CURRENCY_LIST_NAV_SUMMARY',
                    ['#PAGE#' => $current, '#PAGES#' => $total, '#TOTAL#' => $arResult['TOTAL_COUNT']]
                ) ?>
            </p>
        <?php endif; ?>
    <?php endif; ?>
</div>
