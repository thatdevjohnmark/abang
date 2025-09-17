<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class CardHeader extends Component
{
    public $icon;
    public $title;
    public $color;
    public $badge;

    /**
     * Create a new component instance.
     */
    public function __construct($icon = null, $title = null, $color = 'primary', $badge = null)
    {
        $this->icon = $icon;
        $this->title = $title;
        $this->color = $color;
        $this->badge = $badge;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('shared.components.ui.card-header');
    }
}
