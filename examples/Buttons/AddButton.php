<?php

namespace hstanleycrow\EasyPHPDatatableCRUD\Examples\Buttons;

use hstanleycrow\EasyPHPDatatableCRUD\Buttons\BaseLink;
use hstanleycrow\EasyPHPDatatableCRUD\Buttons\LinkClient;
use hstanleycrow\EasyPHPWebComponents\Icon;

/**
 * Styled add button used by the example page via setAddButtonClass().
 *
 * DatatableUIButtons instantiates it as `new AddButton($model)`, so the
 * constructor receives the definition name and builds the "{model}/add/" href.
 */
class AddButton extends BaseLink
{
    protected string $class = 'btn btn-success';
    protected string $buttonText = 'Add';
    protected string $iconClass = 'fa-solid fa-plus';

    public function __construct(?string $DTDefinition)
    {
        $href = $DTDefinition . '/add/';
        $linkContent = (new Icon($this->iconClass, $this->buttonText))->render();
        parent::__construct(new LinkClient($href, $linkContent));
        $this->addClass($this->class);
    }
}
