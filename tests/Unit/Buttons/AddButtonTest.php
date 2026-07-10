<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Tests\Unit\Buttons;

use hstanleycrow\EasyPHPDatatableCRUD\Buttons\AddButton;
use PHPUnit\Framework\TestCase;

class AddButtonTest extends TestCase
{
    public function testBuildsHrefFromDefinitionName(): void
    {
        $html = (new AddButton('user'))->render();

        $this->assertStringContainsString('href="user/add/"', $html);
        $this->assertStringContainsString('>Add</a>', $html);
    }

    public function testAddClassIsApplied(): void
    {
        $button = new AddButton('user');
        $button->addClass('btn btn-primary');

        $this->assertStringContainsString('class="btn btn-primary"', $button->render());
    }
}
