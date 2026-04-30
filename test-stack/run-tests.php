<?php

declare(strict_types=1);

define('ROOT', __DIR__);
define('MODULE_SRC', dirname(__DIR__) . '/local/modules/study.currency');

require ROOT . '/vendor/autoload.php';

putenv('MYSQL_HOST=127.0.0.1:13306');
putenv('MYSQL_DATABASE=bitrix');
putenv('MYSQL_USER=root');
putenv('MYSQL_PASSWORD=root');

\BitrixToolkit\BitrixCi\Bootstrap::migrate();
\BitrixToolkit\BitrixCi\Bootstrap::bootstrap();

$siteRoot = $_SERVER['DOCUMENT_ROOT'];

function step(string $title): void
{
    echo "\n=== {$title} ===\n";
}

function ok(string $msg): void
{
    echo "  [OK] {$msg}\n";
}

function fail(string $msg): never
{
    echo "  [FAIL] {$msg}\n";
    exit(1);
}

step('Clean state from previous runs');
$preConn = \Bitrix\Main\Application::getConnection();
if ($preConn->isTableExists('study_currency')) {
    $preConn->dropTable('study_currency');
    ok('dropped leftover study_currency');
}
if (\Bitrix\Main\ModuleManager::isModuleInstalled('study.currency')) {
    \Bitrix\Main\ModuleManager::unRegisterModule('study.currency');
    ok('unregistered leftover module');
}
$leftoverComponents = $_SERVER['DOCUMENT_ROOT'] . '/local/components/study';
if (is_dir($leftoverComponents)) {
    exec('rm -rf ' . escapeshellarg($leftoverComponents));
    ok('removed leftover components');
}

step('Copy module to local/modules');
$target = $siteRoot . '/local/modules/study.currency';
if (is_dir($target)) {
    exec('rm -rf ' . escapeshellarg($target));
}
@mkdir(dirname($target), 0775, true);
exec('cp -r ' . escapeshellarg(MODULE_SRC) . ' ' . escapeshellarg(dirname($target)));
is_dir($target) ? ok("module copied to {$target}") : fail('copy failed');

step('Run install');
require_once $target . '/install/index.php';
$installer = new study_currency();
$installer->DoInstall();
ok('DoInstall finished without exception');

step('Module is registered');
\Bitrix\Main\ModuleManager::isModuleInstalled('study.currency')
    ? ok('study.currency in b_module')
    : fail('study.currency not registered');

step('Autoload works after install');
\Bitrix\Main\Loader::includeModule('study.currency') ?: fail('Loader::includeModule failed');
class_exists(\Study\Currency\CurrencyTable::class)
    ? ok('Study\\Currency\\CurrencyTable resolvable')
    : fail('CurrencyTable not autoloaded');

step('Verify DB schema');
$conn = \Bitrix\Main\Application::getConnection();
$tableName = \Study\Currency\CurrencyTable::getTableName();
$conn->isTableExists($tableName) ? ok("table {$tableName} exists") : fail("no table {$tableName}");

$schema = $conn->query("SHOW COLUMNS FROM {$tableName}")->fetchAll();
$expected = ['ID' => 'int', 'CODE' => 'varchar', 'DATE' => 'datetime', 'COURSE' => 'double'];
$actual = [];
foreach ($schema as $col) {
    $actual[$col['Field']] = preg_replace('/\(.+/', '', $col['Type']);
}
foreach ($expected as $field => $type) {
    if (!isset($actual[$field])) fail("missing column {$field}");
    if ($actual[$field] !== $type) fail("column {$field} expected {$type}, got {$actual[$field]}");
    ok("column {$field} {$actual[$field]}");
}

step('Verify indexes');
$idx = $conn->query("SHOW INDEX FROM {$tableName}")->fetchAll();
$idxNames = array_unique(array_column($idx, 'Key_name'));
in_array("idx_{$tableName}_code", $idxNames, true) ? ok("idx on CODE") : fail('missing CODE index');
in_array("idx_{$tableName}_date", $idxNames, true) ? ok("idx on DATE") : fail('missing DATE index');

step('Components copied to local/components');
foreach (['currency.list', 'currency.filter'] as $name) {
    $path = $siteRoot . "/local/components/study/{$name}/class.php";
    is_file($path) ? ok("{$path}") : fail("missing {$path}");
}

step('CRUD via ORM');
$now = new \Bitrix\Main\Type\DateTime();

$add = \Study\Currency\CurrencyTable::add(['CODE' => 'USD', 'DATE' => $now, 'COURSE' => 92.45]);
$add->isSuccess() ? ok('add USD') : fail('add USD: ' . implode(';', $add->getErrorMessages()));
$id = (int)$add->getId();

$badCode = \Study\Currency\CurrencyTable::add(['CODE' => 'lower', 'DATE' => $now, 'COURSE' => 1]);
$badCode->isSuccess() ? fail('regex validator did not block lower-case code') : ok('regex validator rejected "lower"');

$shortCode = \Study\Currency\CurrencyTable::add(['CODE' => 'AB', 'DATE' => $now, 'COURSE' => 1]);
$shortCode->isSuccess() ? fail('length validator did not block 2-char code') : ok('length validator rejected "AB"');

$row = \Study\Currency\CurrencyTable::getById($id)->fetch();
$row && $row['CODE'] === 'USD' ? ok('getById returns row') : fail('getById broken');

$count = \Study\Currency\CurrencyTable::getCount(['=CODE' => 'USD']);
$count >= 1 ? ok("getCount(=CODE=USD)={$count}") : fail("getCount returned {$count}");

step('Filter operators (used by currency.list component)');
\Study\Currency\CurrencyTable::add(['CODE' => 'EUR', 'DATE' => $now, 'COURSE' => 99.10]);
\Study\Currency\CurrencyTable::add(['CODE' => 'EUR', 'DATE' => $now, 'COURSE' => 200.00]);

$inRange = \Study\Currency\CurrencyTable::getList([
    'filter' => ['=CODE' => 'EUR', '>=COURSE' => 90, '<=COURSE' => 150],
    'select' => ['ID', 'CODE', 'COURSE'],
])->fetchAll();
count($inRange) === 1 && (float)$inRange[0]['COURSE'] === 99.10
    ? ok('range filter on COURSE works')
    : fail('range filter broken: got ' . json_encode($inRange));

$past = \Bitrix\Main\Type\DateTime::createFromTimestamp(time() - 86400);
$dateRange = \Study\Currency\CurrencyTable::getList([
    'filter' => ['>=DATE' => $past],
    'select' => ['ID'],
])->fetchAll();
count($dateRange) >= 3 ? ok('range filter on DATE works (' . count($dateRange) . ' rows)') : fail('date filter broken');

step('PageNavigation pagination');
for ($i = 0; $i < 25; $i++) {
    \Study\Currency\CurrencyTable::add([
        'CODE' => 'JPY',
        'DATE' => \Bitrix\Main\Type\DateTime::createFromTimestamp(time() - $i * 3600),
        'COURSE' => 0.5 + $i * 0.01,
    ]);
}
$nav = new \Bitrix\Main\UI\PageNavigation('study-test');
$nav->allowAllRecords(false)->setPageSize(10)->setCurrentPage(2);
$page2 = \Study\Currency\CurrencyTable::getList([
    'filter' => ['=CODE' => 'JPY'],
    'order' => ['DATE' => 'DESC'],
    'limit' => $nav->getLimit(),
    'offset' => $nav->getOffset(),
    'count_total' => true,
])->fetchAll();
count($page2) === 10 ? ok('page 2 of 10 returned 10 rows') : fail('pagination broke: got ' . count($page2));

step('Render currency.filter component (real $APPLICATION)');
global $APPLICATION;
$bxRequest = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$forceRequestValue = static function (\Bitrix\Main\HttpRequest $req, string $key, mixed $value): void {
    $ref = new \ReflectionClass(\Bitrix\Main\Type\Dictionary::class);
    $values = $ref->getProperty('values');
    $values->setAccessible(true);
    $arr = $values->getValue($req);
    $arr[$key] = $value;
    $values->setValue($req, $arr);
    $req->getQueryList()->set($key, $value);
};
$forceRequestValue($bxRequest, 'arrFilter', ['CODE' => 'USD']);
$_SERVER['REQUEST_URI'] = '/currency.php?arrFilter%5BCODE%5D=USD';
ob_start();
$APPLICATION->IncludeComponent('study:currency.filter', '.default', [
    'FILTER_NAME' => 'arrFilter',
    'FIELDS' => ['CODE', 'DATE', 'COURSE'],
]);
$filterHtml = ob_get_clean();
str_contains($filterHtml, '<form') && str_contains($filterHtml, 'arrFilter[CODE]') && str_contains($filterHtml, 'value="USD"')
    ? ok('filter form rendered with CODE=USD prefilled')
    : fail("filter html bad: " . substr($filterHtml, 0, 500));

step('Render currency.list component (real $APPLICATION)');
ob_start();
$APPLICATION->IncludeComponent('study:currency.list', '.default', [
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
]);
$listHtml = ob_get_clean();
$rowCount = substr_count($listHtml, '<tr>') - 1; // minus thead row
str_contains($listHtml, '<table') && str_contains($listHtml, 'USD') && $rowCount === 1
    ? ok("list table rendered, 1 USD row (filter applied)")
    : fail("list html bad: rows={$rowCount}, snippet=" . substr(strip_tags($listHtml), 0, 300));

step('Render currency.list with empty filter (pagination should appear)');
$forceRequestValue($bxRequest, 'arrFilter', []);
$GLOBALS['arrFilter'] = [];
ob_start();
$APPLICATION->IncludeComponent('study:currency.list', '.default', [
    'COLUMNS' => ['CODE', 'COURSE'],
    'PAGE_SIZE' => 10,
    'SHOW_PAGINATION' => 'Y',
    'NAV_ID' => 'study-currency',
    'FILTER_NAME' => 'arrFilter',
    'CACHE_TIME' => 0,
]);
$pagedHtml = ob_get_clean();
str_contains($pagedHtml, 'study-currency-list__nav')
    ? ok('pagination block rendered for >10 rows')
    : fail('no pagination in: ' . substr(strip_tags($pagedHtml), 0, 300));

step('Run uninstall');
$installer->DoUninstall();
ok('DoUninstall finished');

$conn->isTableExists($tableName) ? fail("table {$tableName} still exists") : ok("table dropped");
\Bitrix\Main\ModuleManager::isModuleInstalled('study.currency') ? fail('still in b_module') : ok('unregistered');
is_dir($siteRoot . '/local/components/study/currency.list') ? fail('component dir still there') : ok('components removed');

echo "\n=== ALL CHECKS PASSED ===\n";
