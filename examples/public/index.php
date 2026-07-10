<?php

/**
 * Example page that renders a CRUD datatable.
 *
 * Run with the PHP built-in server from this folder:
 *   php -S localhost:8000
 * then open http://localhost:8000/index.php
 */

require __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatableCRUD\DatatableUIBuilder;
use hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons\AddButton;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$datatable = new DatatableUIBuilder(DTDefinition: 'user');
$datatable->setAddButtonClass(AddButton::class);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPHPDatatableCRUD example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous">
    <?= $datatable->autoLoadCssResources() ?>
</head>

<body class="bg-light">
    <div class="container py-4">
        <h1 class="h3 mb-4">Users</h1>
        <div class="card shadow-sm">
            <div class="card-body">
                <?= $datatable->setTableId('users')->render() ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <?= $datatable->autoLoadJsResources() ?>
    <?= $datatable->setAjaxUrl('datatables.php')->autoLoadDatatableJS() ?>
</body>

</html>
