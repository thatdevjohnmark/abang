<?php

namespace App\View\Components\Data;

use Illuminate\View\Component;

class EmptyState extends Component
{
    public $icon;
    public $title;
    public $message;
    public $action;
    public $actionText;
    public $actionIcon;

    /**
     * Create a new component instance.
     *
     * @param string $icon
     * @param string $title
     * @param string $message
     * @param string|null $action
     * @param string $actionText
     * @param string $actionIcon
     */
    public function __construct(
        $icon = 'fa-inbox',
        $title = 'No data found',
        $message = 'There are no items to display at the moment.',
        $action = null,
        $actionText = 'Add New',
        $actionIcon = 'fa-plus'
    ) {
        $this->icon = $icon;
        $this->title = $title;
        $this->message = $message;
        $this->action = $action;
        $this->actionText = $actionText;
        $this->actionIcon = $actionIcon;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('shared.components.data.empty-state');
    }
}
