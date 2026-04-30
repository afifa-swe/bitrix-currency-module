<?php

namespace Study\Currency;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;
use Bitrix\Main\ORM\Fields\Validators\RegExpValidator;

Loc::loadMessages(__FILE__);

class CurrencyTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'study_currency';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary()
                ->configureAutocomplete()
                ->configureTitle(Loc::getMessage('STUDY_CURRENCY_FIELD_ID')),

            (new StringField('CODE'))
                ->configureRequired()
                ->configureSize(10)
                ->addValidator(new LengthValidator(3, 10))
                ->addValidator(new RegExpValidator('/^[A-Z0-9]+$/'))
                ->configureTitle(Loc::getMessage('STUDY_CURRENCY_FIELD_CODE')),

            (new DatetimeField('DATE'))
                ->configureRequired()
                ->configureTitle(Loc::getMessage('STUDY_CURRENCY_FIELD_DATE')),

            (new FloatField('COURSE'))
                ->configureRequired()
                ->configureTitle(Loc::getMessage('STUDY_CURRENCY_FIELD_COURSE')),
        ];
    }
}
