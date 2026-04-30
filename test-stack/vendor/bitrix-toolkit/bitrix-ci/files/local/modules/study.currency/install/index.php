<?php

use Bitrix\Main\Application;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

if (class_exists('study_currency')) {
    return;
}

class study_currency extends CModule
{
    public $MODULE_ID = 'study.currency';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    private const COMPONENT_VENDOR = 'study';
    private const COMPONENTS = ['currency.list', 'currency.filter'];

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('STUDY_CURRENCY_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('STUDY_CURRENCY_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('STUDY_CURRENCY_PARTNER_NAME');
        $this->PARTNER_URI = '';
    }

    public function DoInstall(): bool
    {
        ModuleManager::registerModule($this->MODULE_ID);

        if (!Loader::includeModule($this->MODULE_ID)) {
            ModuleManager::unRegisterModule($this->MODULE_ID);
            throw new \RuntimeException('Failed to include module after registration.');
        }

        $this->InstallDB();
        $this->InstallFiles();

        return true;
    }

    public function DoUninstall(): bool
    {
        $this->UnInstallFiles();
        $this->UnInstallDB();

        ModuleManager::unRegisterModule($this->MODULE_ID);

        return true;
    }

    public function InstallDB(): bool
    {
        Loader::includeModule($this->MODULE_ID);

        $connection = Application::getConnection();
        $tableName = \Study\Currency\CurrencyTable::getTableName();

        if (!$connection->isTableExists($tableName)) {
            \Study\Currency\CurrencyTable::getEntity()->createDbTable();

            $tableNameQuoted = $connection->getSqlHelper()->quote($tableName);
            $connection->queryExecute("CREATE INDEX `idx_{$tableName}_code` ON {$tableNameQuoted} (`CODE`)");
            $connection->queryExecute("CREATE INDEX `idx_{$tableName}_date` ON {$tableNameQuoted} (`DATE`)");
        }

        return true;
    }

    public function UnInstallDB(): bool
    {
        $connection = Application::getConnection();
        $tableName = 'study_currency';

        if ($connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }

        return true;
    }

    public function InstallFiles(): bool
    {
        $source = __DIR__ . '/components';
        $target = Application::getDocumentRoot() . '/local/components';

        if (is_dir($source)) {
            CopyDirFiles($source, $target, true, true);
        }

        return true;
    }

    public function UnInstallFiles(): bool
    {
        $vendorDir = Application::getDocumentRoot() . '/local/components/' . self::COMPONENT_VENDOR;

        if (!Directory::isDirectoryExists($vendorDir)) {
            return true;
        }

        foreach (self::COMPONENTS as $componentName) {
            $componentDir = $vendorDir . '/' . $componentName;
            if (Directory::isDirectoryExists($componentDir)) {
                Directory::deleteDirectory($componentDir);
            }
        }

        $remaining = array_diff(scandir($vendorDir) ?: [], ['.', '..']);
        if (empty($remaining)) {
            Directory::deleteDirectory($vendorDir);
        }

        return true;
    }
}
