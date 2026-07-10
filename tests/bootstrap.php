<?php

require __DIR__ . '/../vendor/autoload.php';

// The datatable resolves definition classes from this namespace. Point it at the
// sample definitions shipped in examples/ so the suite runs without a database.
$_ENV['DT_DEFINITIONS_NAMESPACE'] = '\hstanleycrow\EasyPHPDatatableCRUD\Examples\Definitions';
$_ENV['DT_LANGUAGE'] = 'en';
