<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Modal extends Component
{
    public $id;
    public $title;
    public $icon;
    public $size;

    /**
     * Create a new component instance.
     */
    public function __construct($id = null, $title = null, $icon = null, $size = 'md')
    {
        $this->id = $id;
        $this->title = $title;
        $this->icon = $icon;
        $this->size = $size;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('shared.components.ui.modal');
    }
}
