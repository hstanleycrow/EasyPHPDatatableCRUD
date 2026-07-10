<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Examples\Definitions;

use hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons\DeleteButton;
use hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons\EditButton;

/**
 * Sample table definition consumed by EasyPHPDatatables.
 *
 * The datatable resolves this class from DT_DEFINITIONS_NAMESPACE + ucwords(model),
 * so `new DatatableUIBuilder('user')` loads `...\Examples\Definitions\User`.
 *
 * It also shows a related table: `users` is aliased `a` and joined to `user_status`
 * (alias `b`) in getJoinQuery(). Columns coming from the joined table use `b` in
 * `db_name` and an `as` alias so the value has its own key in the result row.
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
            [
                'view_name' => 'Status',
                'db_name' => '`b`.`name`',
                'field' => 'status_name',
                'as' => 'status_name',
                'format' => 'text',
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
        return "FROM `users` AS `a` INNER JOIN `user_status` AS `b` ON (`a`.`user_status_id` = `b`.`id`)";
    }

    public function getExtraCondition(): string
    {
        return "";
    }
}
