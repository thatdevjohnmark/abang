<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Avatar extends Component
{
    public $size;
    public $icon;
    public $color;
    public $image;

    /**
     * Create a new component instance.
     */
    public function __construct($size = 40, $icon = 'fa-user', $color = 'primary', $image = null)
    {
        $this->size = $size;
        $this->icon = $icon;
        $this->color = $color;
        $this->image = $image;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('shared.components.ui.avatar');
    }
}
