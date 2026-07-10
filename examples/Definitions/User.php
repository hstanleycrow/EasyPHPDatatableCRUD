<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Examples\Definitions;

use hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons\DeleteButton;
use hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons\EditButton;

/**
 * Sample table definition consumed by EasyPHPDatatables.
 *
 * The datatable resolves this class from DT_DEFINITIONS_NAMESPACE + ucwords(model),
 * so `new DatatableUIBuilder('user')` loads `...\Examples\Definitions\User`.
 */
class User
{
    public string $dbTable = 'users';
    public string $model = 'user';
    public string $primaryKey = 'id';

    public function getColumns(): array
    {
        return [
            [
                'view_name' => 'Id',
                'db_name' => '`a`.`id`',
                'field' => 'id',
                'format' => 'text',
            ],
            [
                'view_name' => 'Name',
                'db_name' => '`a`.`name`',
                'field' => 'name',
                'format' => 'text',
            ],
            [
                'view_name' => 'Username',
                'db_name' => '`a`.`username`',
                'field' => 'username',
                'format' => 'text',
            ],
            [
                'view_name' => 'Active',
                'db_name' => '`a`.`active`',
                'field' => 'active',
                'format' => 'text',
            ],
            [
                'view_name' => 'Created at',
                'db_name' => '`a`.`created_at`',
                'field' => 'created_at',
                'format' => 'date',
            ],
        ];
    }

    public function getButtons(): array
    {
        return [
            [
                'button_id' => 'edit',
                'view_name' => 'Edit',
                'db_name' => '`a`.`id`',
                'field' => 'id',
                'path' => 'edit',
                'buttonText' => 'Edit',
                'buttonClass' => EditButton::class,
            ],
            [
                'button_id' => 'delete',
                'view_name' => 'Delete',
                'db_name' => '`a`.`id`',
                'field' => 'id',
                'path' => 'delete',
                'buttonText' => 'Delete',
                'buttonClass' => DeleteButton::class,
            ],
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
