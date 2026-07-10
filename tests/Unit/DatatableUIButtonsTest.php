<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Tests\Unit;

use hstanleycrow\EasyPHPDatatableCRUD\Buttons\AddButton;
use hstanleycrow\EasyPHPDatatableCRUD\DatatableUIButtons;
use PHPUnit\Framework\TestCase;

class DatatableUIButtonsTest extends TestCase
{
    public function testGetAddButtonRendersDefaultAddButton(): void
    {
        $buttons = (new DatatableUIButtons())->setDTDefinition('user');

        $this->assertStringContainsString('href="user/add/"', $buttons->getAddButton());
    }

    public function testSetAddButtonClassSwapsTheRenderedButton(): void
    {
        $buttons = (new DatatableUIButtons())->setDTDefinition('user');
        $buttons->setAddButtonClass(AddButton::class);

        $this->assertStringContainsString('>Add</a>', $buttons->getAddButton());
    }
}
