# EasyPHPDatatableCRUD

Constructor de UI en PHP que genera datatables CRUD listas para usar sobre
[EasyPHPDatatables](https://github.com/hstanleycrow/EasyPHPDatatables). Describes la
tabla una sola vez (columnas, joins, botones de acción) y el builder produce el markup,
las etiquetas de recursos CSS/JS y el cableado de server-side de DataTables.

English version: [README.md](README.md).

## Alcance: qué hace y qué no

Esta librería se encarga del **listado** (la "R" de CRUD): renderiza la tabla, cablea el
server-side de DataTables y pinta los botones de acción. Los botones son solo enlaces a
rutas que tú eliges (`user/edit/1/`, `user/delete/1/`, `user/add/`). **Construir las
páginas de crear / editar / borrar detrás de esos enlaces es tu responsabilidad** — la
librería no genera formularios ni escribe en la base de datos.

## Requisitos

- PHP `^8.2`
- `ext-pdo`, `ext-json`
- Una **base de datos MySQL** con al menos una tabla para listar
- `hstanleycrow/easyphpdatatables` `^2.0`

## Instalación

```bash
composer require hstanleycrow/easyphpdatatablecrud
```

## Cómo funciona

Cooperan tres piezas:

1. **Una clase de definición** que describe la tabla (columnas, primary key, join,
   botones). La librería la resuelve desde `DT_DEFINITIONS_NAMESPACE` + el nombre del
   modelo, así que `new DatatableUIBuilder('user')` carga `{DT_DEFINITIONS_NAMESPACE}\User`.
2. **Una página** que renderiza la tabla y la apunta a un endpoint AJAX.
3. **Un endpoint AJAX** que responde las peticiones server-side de DataTables.

Hay un ejemplo completo y ejecutable en [examples/](examples/).

## Ejecutar el ejemplo incluido

El ejemplo lista una tabla `users` y muestra botones de acción estilizados construidos con
iconos de [EasyPHPWebComponents](https://github.com/hstanleycrow/EasyPHPWebComponents).

1. **Instala las dependencias** (incluye las de desarrollo, para que resuelvan los botones
   del ejemplo):

   ```bash
   composer install
   ```

2. **Crea una base de datos y carga la tabla de muestra + datos semilla:**

   ```bash
   mysql -u root -p tu_base_de_datos < examples/schema.sql
   ```

   Las columnas de la tabla deben coincidir con lo que referencia la definición. Mira
   [examples/schema.sql](examples/schema.sql) y
   [examples/Definitions/User.php](examples/Definitions/User.php).

3. **Configura el entorno.** Copia la plantilla y completa tu base de datos:

   ```bash
   cp examples/.env.example examples/.env
   ```

   Como mínimo define `DATABASE_NAME`, `DATABASE_USERNAME`, `DATABASE_PASSWORD` y mantén
   `DT_DEFINITIONS_NAMESPACE` apuntando a las definiciones del ejemplo.

4. **Sírvelo** y abre la página:

   ```bash
   php -S 127.0.0.1:8000 -t examples/public
   # http://127.0.0.1:8000/
   ```

   En Apache (XAMPP) entra a la carpeta `examples/public/` **con la barra final** —
   `setAjaxUrl('datatables.php')` se resuelve relativo a la URL actual.

## Inicio rápido

> La datatable solo lee columnas que existan de verdad. Cada `db_name` (y cualquier join
> en `getJoinQuery()`) debe referenciar columnas reales, o el endpoint AJAX devuelve un
> error SQL.

### 1. Define la tabla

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

    public function getJoinQuery(): string
    {
        return "FROM `users` AS `a`";
    }

    public function getExtraCondition(): string
    {
        return "";
    }
}
```

### 2. Renderiza la página

```php
<?php

require 'vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatableCRUD\DatatableUIBuilder;

Dotenv::createImmutable(__DIR__)->load();

$datatable = new DatatableUIBuilder(DTDefinition: 'user');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $datatable->autoLoadCssResources() ?>
</head>
<body>
    <div class="container">
        <?= $datatable->setTableId('users')->render() ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <?= $datatable->autoLoadJsResources() ?>
    <?= $datatable->setAjaxUrl('datatables.php')->autoLoadDatatableJS() ?>
</body>
</html>
```

`setAjaxUrl()` es **obligatorio** antes de `autoLoadDatatableJS()`; de lo contrario lanza excepción.

### 3. Expón el endpoint AJAX

`datatables.php` en tu webroot:

```php
<?php

require 'vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatables\SSP;

// EasyPHPDatatables ya no carga .env por sí sola: puebla $_ENV primero,
// o inyecta tu propia conexión con SSP::handle($pdo).
Dotenv::createImmutable(__DIR__)->load();

SSP::handle();
```

## Tablas relacionadas (joins)

Un CRUD real rara vez muestra una sola tabla. La definición arma el `SELECT` a partir de
tus columnas y el `FROM ... JOIN` desde `getJoinQuery()`, así que puedes traer columnas de
tablas relacionadas. Las convenciones:

- La tabla principal se aliasa **`a`**; cada tabla unida recibe su propio alias (`b`, `c`, …).
- `getJoinQuery()` devuelve solo la parte `FROM ... JOIN ...`. La librería construye el
  `SELECT` por ti a partir del `db_name` de cada columna.
- Una columna que viene de una tabla unida usa el alias de esa tabla en `db_name` **y debe
  declarar un alias `as`**, para que su valor caiga bajo su propia clave en la fila.

```php
public function getColumns(): array
{
    return [
        ['view_name' => 'Id',     'db_name' => '`a`.`id`',   'field' => 'id',     'format' => 'text'],
        ['view_name' => 'Nombre', 'db_name' => '`a`.`name`', 'field' => 'name',   'format' => 'text'],
        // Columna de la tabla unida: alias `b`, más un alias `as`.
        ['view_name' => 'Estado', 'db_name' => '`b`.`name`', 'field' => 'status_name', 'as' => 'status_name', 'format' => 'text'],
    ];
}

public function getJoinQuery(): string
{
    return "FROM `users` AS `a` INNER JOIN `user_status` AS `b` ON (`a`.`user_status_id` = `b`.`id`)";
}
```

Usa `getExtraCondition()` para un `WHERE` fijo (p.ej. `"WHERE `a`.`active` = 'S'"`) que
se aplica encima de la búsqueda de DataTables. Una versión completa y ejecutable de este
join está en [examples/Definitions/User.php](examples/Definitions/User.php), con su
esquema en [examples/schema.sql](examples/schema.sql).

## API pública (`DatatableUIBuilder`)

| Método | Devuelve | Descripción |
| --- | --- | --- |
| `__construct(string $DTDefinition, ?array $dtDisabledIdButtons = [])` | — | Carga la definición resuelta desde `DT_DEFINITIONS_NAMESPACE`. |
| `setAjaxUrl(string $ajaxUrl)` | `self` | URL del endpoint de server-processing. Obligatorio antes de `autoLoadDatatableJS()`. |
| `setTableId(string $tableId)` | `self` | Fija el id del `<table>`. |
| `addCssClass(string $class)` | `self` | Agrega una clase CSS a la tabla. |
| `setDTLanguage(string $language)` | `self` | `en`, `es` o `es-MX`. |
| `setDTRowsPerPage(int $rowsPerPage = 25)` | `self` | Tamaño de página por defecto. |
| `setDefaultOrder(int $column, string $dir = 'asc')` | `self` | Orden inicial. `$column` es un índice base 0 sobre las columnas renderizadas; si no se llama, DataTables aplica su propio default. |
| `setFramework(string $framework)` | `void` | `bootstrap3\|bootstrap4\|bootstrap5\|bulma\|foundation\|jquery\|semantic`. |
| `changeButtonsToRender(array $buttonsToRender = [])` | `self` | Activa/desactiva el botón add integrado, p.ej. `['add' => false]`. |
| `setAddButtonClass(string $class)` | `self` | Cambia la clase usada para renderizar el botón add. |
| `render()` | `string` | El markup de la datatable con el contenedor del botón add. |
| `autoLoadCssResources()` | `string` | Etiquetas `<link>` que necesita la datatable. |
| `autoLoadJsResources()` | `string` | Etiquetas `<script>` que necesita la datatable. |
| `autoLoadDatatableJS()` | `string` | Script de inicialización. Requiere `setAjaxUrl()`. |

## Botones de acción estilizados

Sin `buttonClass`, los botones se renderizan como enlaces `<a>` pelados. Para obtener
botones estilizados (clases de Bootstrap, iconos, …), apunta cada botón a una clase que
reciba el `href` de destino y devuelva HTML desde `render()`:

```php
// En el getButtons() de la definición:
[
    'button_id'   => 'edit',
    'view_name'   => 'Editar',
    'db_name'     => '`a`.`id`',
    'field'       => 'id',
    'path'        => 'editar',
    'buttonText'  => 'Editar',
    'buttonClass' => \App\Buttons\EditButton::class,
],
```

El botón "add" integrado se cambia aparte, en el builder:

```php
$datatable->setAddButtonClass(\App\Buttons\AddButton::class);
```

Mira [examples/Buttons/](examples/Buttons/) para `AddButton`, `EditButton` y
`DeleteButton` construidos sobre los iconos de
[EasyPHPWebComponents](https://github.com/hstanleycrow/EasyPHPWebComponents), y
[examples/Definitions/User.php](examples/Definitions/User.php) para ver cómo se conectan.
Carga un framework CSS y un set de iconos (p.ej. Bootstrap + Font Awesome) en la página
para que las clases surtan efecto.

## Configuración

La datatable lee su configuración desde `$_ENV`. Copia
[examples/.env.example](examples/.env.example) y ajústalo:

| Variable | Propósito |
| --- | --- |
| `DATABASE_HOST` / `DATABASE_NAME` / `DATABASE_USERNAME` / `DATABASE_PASSWORD` | Conexión. |
| `DATABASE_PORT` | Opcional, por defecto `3306`. |
| `DATABASE_CHARSET` | Nombre de charset opcional, por defecto `utf8mb4`. |
| `DT_DEFINITIONS_NAMESPACE` | Namespace donde viven tus clases de definición. |
| `DT_LANGUAGE` | `en`, `es` o `es-MX`. |
| `DT_PAGE_LENGTH`, `DT_DATE_FORMAT`, `DT_MONEY_SYMBOL`, … | Formato y presentación. |

## Tests

```bash
composer install
vendor/bin/phpunit
```

## Licencia

MIT.
