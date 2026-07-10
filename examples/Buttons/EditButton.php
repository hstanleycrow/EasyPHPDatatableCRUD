<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons;

use hstanleycrow\EasyPHPDatatableCRUD\Buttons\BaseLink;
use hstanleycrow\EasyPHPDatatableCRUD\Buttons\LinkClient;
use hstanleycrow\EasyPHPWebComponents\Icon;

/**
 * Example of a custom action button decorated with an EasyPHPWebComponents icon.
 *
 * Plug it into a definition via the `buttonClass` key in getButtons().
 */
class EditButton extends BaseLink
{
    protected string $class = 'btn btn-warning';
    protected string $buttonText = 'Edit';
    protected string $iconClass = 'fa-solid fa-pen-to-square';
    protected string $iconPosition = 'left';

    public function __construct(string $href)
    {
        $linkContent = (new Icon($this->iconClass, $this->buttonText, $this->iconPosition))->render();
        parent::__construct(new LinkClient($href, $linkContent));
        $this->addClass($this->class);
    }
}
