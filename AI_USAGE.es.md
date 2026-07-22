# AI_USAGE — EasyPHPDatatableCRUD

Especificación orientada a máquina para consumir esta librería. English version:
[AI_USAGE.md](AI_USAGE.md).

## Paquete

- Nombre: `hstanleycrow/easyphpdatatablecrud`
- Namespace raíz: `hstanleycrow\EasyPHPDatatableCRUD`
- Requiere: PHP `^8.2`, `ext-pdo`, `ext-json`, `hstanleycrow/easyphpdatatables:^2.0`
- BD subyacente: PDO-MySQL
- Instalación: `composer require hstanleycrow/easyphpdatatablecrud`

## Modelo mental

`DatatableUIBuilder` es una fachada sobre `hstanleycrow\EasyPHPDatatables\Datatable`.
Renderiza markup orientado a CRUD (tabla + botón add) y emite las etiquetas CSS/JS y el
script de inicialización de DataTables. Los datos los sirve un endpoint AJAX aparte que
llama a `hstanleycrow\EasyPHPDatatables\SSP::handle()`.

Alcance: la librería cubre el listado (lectura) y renderiza solo los enlaces de los
botones de acción. No genera formularios ni ejecuta escrituras de crear/editar/borrar;
las páginas detrás de las rutas de los botones (`{model}/edit/{id}/`, etc.) son
responsabilidad del consumidor.

Siempre intervienen tres archivos:
1. Clase de definición (describe la tabla).
2. Página (renderiza el markup, fija la URL AJAX).
3. Endpoint AJAX (server-side processing).

## Contrato de la definición

El builder resuelve la clase como `{DT_DEFINITIONS_NAMESPACE}\{ucwords($model)}`.
`new DatatableUIBuilder('user')` carga entonces `{DT_DEFINITIONS_NAMESPACE}\User`.

Una clase de definición DEBE exponer:

```
public string $dbTable;
public string $model;
public string $primaryKey;
public function getColumns(): array;         // lista de arrays de columna (ver abajo)
public function getButtons(): array;          // lista de arrays de botón de acción
public function getJoinQuery(): string;        // "FROM `tabla` AS `a` ..." (el SELECT lo arma la lib)
public function getExtraCondition(): string;   // WHERE extra, o ""
```

Claves del array de columna: `view_name`, `db_name`, `field`, `format` (`text|date|datetime|time|money|percentage|...`), opcional `as`.
Joins: la tabla principal se aliasa `a`; las unidas reciben `b`, `c`, … `getJoinQuery()`
devuelve solo `FROM ... JOIN ...` (la lib arma el `SELECT`). Una columna de una tabla unida
usa ese alias en `db_name` y DEBE declarar un alias `as`, p.ej.
`['view_name'=>'Estado','db_name'=>'`b`.`name`','field'=>'status_name','as'=>'status_name','format'=>'text']`.
Claves del array de botón: `button_id`, `view_name`, `db_name`, `field`, `path`, `buttonText`, opcional `buttonClass`.

## API — `DatatableUIBuilder`

```php
__construct(string $DTDefinition, ?array $dtDisabledIdButtons = [])
setAjaxUrl(string $ajaxUrl): self          // OBLIGATORIO antes de autoLoadDatatableJS()
setTableId(string $tableId): self
addCssClass(string $class): self
setDTLanguage(string $language): self       // 'en' | 'es' | 'es-MX'
setDTRowsPerPage(int $rowsPerPage = 25): self
setDefaultOrder(int $column, string $dir = 'asc'): self   // $column es índice base 0 sobre las columnas renderizadas; las columnas de botones van después de las de datos
setFramework(string $framework): void       // bootstrap3|bootstrap4|bootstrap5|bulma|foundation|jquery|semantic
changeButtonsToRender(array $buttonsToRender = []): self   // p.ej. ['add' => false]
setAddButtonClass(string $class): self
render(): string
autoLoadCssResources(): string
autoLoadJsResources(): string
autoLoadDatatableJS(): string               // lanza \Exception si no se llamó setAjaxUrl()
```

## Ejemplo mínimo completo

Definición — `app/Datatables/User.php`:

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
            ['view_name' => 'Id',     'db_name' => '`a`.`id`',   'field' => 'id',   'format' => 'text'],
            ['view_name' => 'Nombre', 'db_name' => '`a`.`name`', 'field' => 'name', 'format' => 'text'],
        ];
    }

    public function getButtons(): array
    {
        return [
            ['button_id' => 'edit', 'view_name' => 'Editar', 'db_name' => '`a`.`id`', 'field' => 'id', 'path' => 'editar', 'buttonText' => 'Editar'],
        ];
    }

    public function getJoinQuery(): string { return "FROM `users` AS `a`"; }
    public function getExtraCondition(): string { return ""; }
}
```

Página — `public/index.php`:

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

SSP::handle();               // o SSP::handle($pdo) para inyectar una conexión
```

## Variables de entorno

Obligatorias: `DATABASE_HOST`, `DATABASE_NAME`, `DATABASE_USERNAME`, `DATABASE_PASSWORD`,
`DT_DEFINITIONS_NAMESPACE`.
Opcionales: `DATABASE_PORT` (default `3306`), `DATABASE_CHARSET` (default `utf8mb4`),
`DT_LANGUAGE`, `DT_PAGE_LENGTH`, `DT_DATE_FORMAT`, `DT_DATETIME_FORMAT`, `DT_TIME_FORMAT`,
`DT_MONEY_SYMBOL`, `DT_DECIMAL_SEPARATOR`, `DT_THOUSAND_SEPARATOR`, `DT_DECIMALS`,
`DT_PERCENTAGE_POS`, `DT_TABLE_CLASSES`, `DT_MAILTO_CLASSES`, `DT_IMAGE_CLASSES`,
`DT_ERROR_MESSAGE`.

## Modos de fallo

- `autoLoadDatatableJS()` lanza `\Exception('Ajax URL is required...')` si no se llamó
  antes a `setAjaxUrl()`.
- El endpoint AJAX falla si `$_ENV['DATABASE_HOST']` no está definido: EasyPHPDatatables
  ya no carga `.env` sola; cárgalo (Dotenv) o inyecta un `\PDO` en `SSP::handle()`.
- Clase de definición no encontrada: `DT_DEFINITIONS_NAMESPACE` no resuelve a
  `{namespace}\{ucwords($model)}`, o la clase no es autocargable.
- `DATABASE_CHARSET` debe ser un nombre de charset (`utf8mb4`), no una sentencia
  `SET NAMES ...`.
