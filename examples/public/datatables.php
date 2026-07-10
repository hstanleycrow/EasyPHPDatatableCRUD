<?php

/**
 * AJAX endpoint for DataTables server-side processing.
 *
 * DataTables calls this URL (see index.php -> setAjaxUrl). The library reads the
 * request, resolves the definition, queries the database and echoes JSON.
 * EasyPHPDatatables no longer loads .env on its own, so the consumer must populate
 * $_ENV (or inject a \PDO into SSP::handle()) before calling it.
 */

require __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use hstanleycrow\EasyPHPDatatables\SSP;

Dotenv::createImmutable(__DIR__ . '/..')->load();

SSP::handle();
