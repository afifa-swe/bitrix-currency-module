<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$filterName = htmlspecialcharsbx($arResult['FILTER_NAME']);
$values = $arResult['VALUES'];
$fields = $arResult['FIELDS'];
?>

<form class="study-currency-filter"
      method="get"
      action="<?= htmlspecialcharsbx($arResult['FORM_ACTION']) ?>">

    <?php if (in_array('CODE', $fields, true)): ?>
        <div class="study-currency-filter__row">
            <label for="study-currency-filter-code">
                <?= Loc::getMessage('STUDY_CURRENCY_FILTER_LABEL_CODE') ?>
            </label>
            <input id="study-currency-filter-code"
                   type="text"
                   maxlength="10"
                   placeholder="USD"
                   name="<?= $filterName ?>[CODE]"
                   value="<?= htmlspecialcharsbx($values['CODE']) ?>">
        </div>
    <?php endif; ?>

    <?php if (in_array('DATE', $fields, true)): ?>
        <div class="study-currency-filter__row">
            <label for="study-currency-filter-date-from">
                <?= Loc::getMessage('STUDY_CURRENCY_FILTER_LABEL_DATE_FROM') ?>
            </label>
            <input id="study-currency-filter-date-from"
                   type="date"
                   name="<?= $filterName ?>[DATE_FROM]"
                   value="<?= htmlspecialcharsbx($values['DATE_FROM']) ?>">
        </div>
        <div class="study-currency-filter__row">
            <label for="study-currency-filter-date-to">
                <?= Loc::getMessage('STUDY_CURRENCY_FILTER_LABEL_DATE_TO') ?>
            </label>
            <input id="study-currency-filter-date-to"
                   type="date"
                   name="<?= $filterName ?>[DATE_TO]"
                   value="<?= htmlspecialcharsbx($values['DATE_TO']) ?>">
        </div>
    <?php endif; ?>

    <?php if (in_array('COURSE', $fields, true)): ?>
        <div class="study-currency-filter__row">
            <label for="study-currency-filter-course-from">
                <?= Loc::getMessage('STUDY_CURRENCY_FILTER_LABEL_COURSE_FROM') ?>
            </label>
            <input id="study-currency-filter-course-from"
                   type="number"
                   step="0.0001"
                   name="<?= $filterName ?>[COURSE_FROM]"
                   value="<?= htmlspecialcharsbx($values['COURSE_FROM']) ?>">
        </div>
        <div class="study-currency-filter__row">
            <label for="study-currency-filter-course-to">
                <?= Loc::getMessage('STUDY_CURRENCY_FILTER_LABEL_COURSE_TO') ?>
            </label>
            <input id="study-currency-filter-course-to"
                   type="number"
                   step="0.0001"
                   name="<?= $filterName ?>[COURSE_TO]"
                   value="<?= htmlspecialcharsbx($values['COURSE_TO']) ?>">
        </div>
    <?php endif; ?>

    <div class="study-currency-filter__row study-currency-filter__row--actions">
        <button type="submit" class="study-currency-filter__submit">
            <?= Loc::getMessage('STUDY_CURRENCY_FILTER_SUBMIT') ?>
        </button>
        <a class="study-currency-filter__reset" href="<?= htmlspecialcharsbx($arResult['FORM_ACTION']) ?>">
            <?= Loc::getMessage('STUDY_CURRENCY_FILTER_RESET') ?>
        </a>
    </div>
</form>
