<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Tests\Unit\Buttons;

use hstanleycrow\EasyPHPDatatableCRUD\Buttons\Link;
use PHPUnit\Framework\TestCase;

class LinkTest extends TestCase
{
    public function testRendersAnchorWithHrefAndContent(): void
    {
        $link = new Link('user/edit/1', 'Edit');

        $html = $link->render();

        $this->assertStringContainsString('<a ', $html);
        $this->assertStringContainsString('href="user/edit/1"', $html);
        $this->assertStringContainsString('>Edit</a>', $html);
        $this->assertStringContainsString('target="_self"', $html);
    }

    public function testAddClassAppendsToClassAttribute(): void
    {
        $link = (new Link('#', 'x'))->addClass('btn')->addClass(' btn-primary');

        $this->assertStringContainsString('class="btn btn-primary"', $link->render());
    }

    public function testOptionalAttributesAreOmittedWhenUnset(): void
    {
        $html = (new Link('#', 'x'))->render();

        $this->assertStringNotContainsString('rel=', $html);
        $this->assertStringNotContainsString('download=', $html);
    }

    public function testOptionalAttributesAreRenderedWhenSet(): void
    {
        $html = (new Link('#', 'x'))
            ->setRel('noopener')
            ->setDownload('file.pdf')
            ->setTarget('_blank')
            ->render();

        $this->assertStringContainsString('rel="noopener"', $html);
        $this->assertStringContainsString('download="file.pdf"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
    }
}
