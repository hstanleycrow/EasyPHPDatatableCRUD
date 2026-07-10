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
class DeleteButton extends BaseLink
{
    protected string $class = 'btn btn-outline-danger';
    protected string $buttonText = 'Delete';
    protected string $iconClass = 'fa-solid fa-trash';
    protected string $iconPosition = 'left';

    public function __construct(string $href)
    {
        $linkContent = (new Icon($this->iconClass, $this->buttonText, $this->iconPosition))->render();
        parent::__construct(new LinkClient($href, $linkContent));
        $this->addClass($this->class);
    }
}
