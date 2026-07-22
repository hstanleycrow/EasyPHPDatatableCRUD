# AI_USAGE — EasyPHPDatatableCRUD

Machine-oriented specification for consuming this library. Spanish version:
[AI_USAGE.es.md](AI_USAGE.es.md).

## Package

- Name: `hstanleycrow/easyphpdatatablecrud`
- Root namespace: `hstanleycrow\EasyPHPDatatableCRUD`
- Requires: PHP `^8.2`, `ext-pdo`, `ext-json`, `hstanleycrow/easyphpdatatables:^2.0`
- Backing DB: PDO-MySQL
- Install: `composer require hstanleycrow/easyphpdatatablecrud`

## Mental model

`DatatableUIBuilder` is a facade over `hstanleycrow\EasyPHPDatatables\Datatable`. It
renders CRUD-oriented markup (table + an add button) and emits the CSS/JS tags and the
DataTables init script. Actual data is served by a separate AJAX endpoint that calls
`hstanleycrow\EasyPHPDatatables\SSP::handle()`.

Scope: the library covers the listing (read) and renders the action-button links only.
It does not generate forms or perform create/update/delete writes; the pages behind the
button paths (`{model}/edit/{id}/`, etc.) are the consumer's responsibility.

Three files are always involved:
1. Definition class (describes the table).
2. Page (renders markup, sets the AJAX URL).
3. AJAX endpoint (server-side processing).

## Definition contract

The builder resolves the class as `{DT_DEFINITIONS_NAMESPACE}\{ucwords($model)}`.
`new DatatableUIBuilder('user')` therefore loads `{DT_DEFINITIONS_NAMESPACE}\User`.

A definition class MUST expose:

```
public string $dbTable;
public string $model;
public string $primaryKey;
public function getColumns(): array;         // list of column arrays (see below)
public function getButtons(): array;          // list of action-button arrays
public function getJoinQuery(): string;        // "FROM `table` AS `a` ..." (SELECT is built by the lib)
public function getExtraCondition(): string;   // extra WHERE, or "" 
```

Column array keys: `view_name`, `db_name`, `field`, `format` (`text|date|datetime|time|money|percentage|...`), optional `as`.
Joins: the main table is aliased `a`; joined tables get `b`, `c`, … `getJoinQuery()` returns
only `FROM ... JOIN ...` (the lib builds the `SELECT`). A column from a joined table uses
that alias in `db_name` and MUST declare an `as` alias, e.g.
`['view_name'=>'Status','db_name'=>'`b`.`name`','field'=>'status_name','as'=>'status_name','format'=>'text']`.
Button array keys: `button_id`, `view_name`, `db_name`, `field`, `path`, `buttonText`, optional `buttonClass`.

## API — `DatatableUIBuilder`

```php
__construct(string $DTDefinition, ?array $dtDisabledIdButtons = [])
setAjaxUrl(string $ajaxUrl): self          // REQUIRED before autoLoadDatatableJS()
setTableId(string $tableId): self
addCssClass(string $class): self
setDTLanguage(string $language): self       // 'en' | 'es' | 'es-MX'
setDTRowsPerPage(int $rowsPerPage = 25): self
setDefaultOrder(int $column, string $dir = 'asc'): self   // $column is 0-based over rendered columns; button columns come after data columns
setFramework(string $framework): void       // bootstrap3|bootstrap4|bootstrap5|bulma|foundation|jquery|semantic
changeButtonsToRender(array $buttonsToRender = []): self   // e.g. ['add' => false]
setAddButtonClass(string $class): self
render(): string
autoLoadCssResources(): string
autoLoadJsResources(): string
autoLoadDatatableJS(): string               // throws \Exception if setAjaxUrl() was not called
```

## Minimal complete example

Definition — `app/Datatables/User.php`:

```php
<?php

namespace App\Datatables;

class User
{
    public string $dbTable = 'users';
    public string $model = 'user';
    public string $primaryKey = 'id';

    public function getColumns(): array
    {
        return [
            ['view_name' => 'Id',   'db_name' => '`a`.`id`',   'field' => 'id',   'format' => 'text'],
            ['view_name' => 'Name', 'db_name' => '`a`.`name`', 'field' => 'name', 'format' => 'text'],
        ];
    }

    public function getButtons(): array
    {
        return [
            ['button_id' => 'edit', 'view_name' => 'Edit', 'db_name' => '`a`.`id`', 'field' => 'id', 'path' => 'edit', 'buttonText' => 'Edit'],
        ];
    }

    public function getJoinQuery(): string { return "FROM `users` AS `a`"; }
    public function getExtraCondition(): string { return ""; }
}
```

Page — `public/index.php`:

```php
<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatableCRUD\DatatableUIBuilder;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$datatable = new DatatableUIBuilder(DTDefinition: 'user');

echo $datatable->autoLoadCssResources();
echo $datatable->setTableId('users')->render();
echo $datatable->autoLoadJsResources();
echo $datatable->setAjaxUrl('datatables.php')->autoLoadDatatableJS();
```

Endpoint — `public/datatables.php`:

```php
<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatables\SSP;

Dotenv::createImmutable(__DIR__ . '/..')->load();

SSP::handle();               // or SSP::handle($pdo) to inject a connection
```

## Environment variables

Required: `DATABASE_HOST`, `DATABASE_NAME`, `DATABASE_USERNAME`, `DATABASE_PASSWORD`,
`DT_DEFINITIONS_NAMESPACE`.
Optional: `DATABASE_PORT` (default `3306`), `DATABASE_CHARSET` (default `utf8mb4`),
`DT_LANGUAGE`, `DT_PAGE_LENGTH`, `DT_DATE_FORMAT`, `DT_DATETIME_FORMAT`, `DT_TIME_FORMAT`,
`DT_MONEY_SYMBOL`, `DT_DECIMAL_SEPARATOR`, `DT_THOUSAND_SEPARATOR`, `DT_DECIMALS`,
`DT_PERCENTAGE_POS`, `DT_TABLE_CLASSES`, `DT_MAILTO_CLASSES`, `DT_IMAGE_CLASSES`,
`DT_ERROR_MESSAGE`.

## Failure modes

- `autoLoadDatatableJS()` throws `\Exception('Ajax URL is required...')` if `setAjaxUrl()`
  was not called first.
- The AJAX endpoint throws if `$_ENV['DATABASE_HOST']` is unset: EasyPHPDatatables does
  not load `.env` itself — load it (Dotenv) or inject a `\PDO` into `SSP::handle()`.
- Definition class not found: `DT_DEFINITIONS_NAMESPACE` does not resolve to
  `{namespace}\{ucwords($model)}`, or the class is not autoloadable.
- `DATABASE_CHARSET` must be a charset name (`utf8mb4`), not a `SET NAMES ...` statement.
