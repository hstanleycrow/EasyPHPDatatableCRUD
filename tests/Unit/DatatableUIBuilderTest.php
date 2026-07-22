<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Tests\Unit;

use hstanleycrow\EasyPHPDatatableCRUD\DatatableUIBuilder;
use PHPUnit\Framework\TestCase;

class DatatableUIBuilderTest extends TestCase
{
    public function testRenderWrapsTableAndAddButtonByDefault(): void
    {
        $html = (new DatatableUIBuilder('user'))->setTableId('users')->render();

        $this->assertStringContainsString('id="dtcontainer"', $html);
        $this->assertStringContainsString('id="addButtonContainer"', $html);
        $this->assertStringContainsString('users', $html);
    }

    public function testChangeButtonsToRenderCanHideAddButton(): void
    {
        $html = (new DatatableUIBuilder('user'))
            ->changeButtonsToRender(['add' => false])
            ->render();

        $this->assertStringNotContainsString('id="addButtonContainer"', $html);
    }

    public function testSetAjaxUrlIsFluent(): void
    {
        $builder = new DatatableUIBuilder('user');

        $this->assertSame($builder, $builder->setAjaxUrl('datatables.php'));
    }

    public function testAutoLoadDatatableJsEmbedsAjaxUrl(): void
    {
        $js = (new DatatableUIBuilder('user'))
            ->setAjaxUrl('datatables.php')
            ->autoLoadDatatableJS();

        $this->assertStringContainsString('datatables.php', $js);
    }

    public function testAutoLoadDatatableJsThrowsWhenAjaxUrlMissing(): void
    {
        $this->expectException(\Exception::class);

        (new DatatableUIBuilder('user'))->autoLoadDatatableJS();
    }

    public function testSetDefaultOrderIsFluentAndReachesGeneratedJs(): void
    {
        $builder = new DatatableUIBuilder('user');

        $this->assertSame($builder, $builder->setDefaultOrder(2, 'desc'));

        $js = $builder->setAjaxUrl('datatables.php')->autoLoadDatatableJS();

        $this->assertStringContainsString('order: [[2, "desc"]]', $js);
    }
}
