<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Card extends Component
{
    public $title;
    public $subtitle;
    public $header;
    public $body;
    public $footer;
    public $hover;
    public $elevated;
    public $class;

    /**
     * Create a new component instance.
     *
     * @param string|null $title
     * @param string|null $subtitle
     * @param string|null $header
     * @param string|null $body
     * @param string|null $footer
     * @param bool $hover
     * @param bool $elevated
     * @param string $class
     */
    public function __construct(
        $title = null,
        $subtitle = null,
        $header = null,
        $body = null,
        $footer = null,
        $hover = false,
        $elevated = false,
        $class = ''
    ) {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->header = $header;
        $this->body = $body;
        $this->footer = $footer;
        $this->hover = $hover;
        $this->elevated = $elevated;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('shared.components.ui.card');
    }
}
