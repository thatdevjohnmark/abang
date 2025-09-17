<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class DataField extends Component
{
    public $label;
    public $value;

    /**
     * Create a new component instance.
     */
    public function __construct($label = null, $value = null)
    {
        $this->label = $label;
        $this->value = $value;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('shared.components.ui.data-field');
    }
}
