<?php

namespace App\View\Components\Data;

use Illuminate\View\Component;

class Pagination extends Component
{
    public $paginator;
    public $elements;
    public $showInfo;
    public $showPerPage;
    public $perPageOptions;

    /**
     * Create a new component instance.
     *
     * @param mixed $paginator
     * @param array|null $elements
     * @param bool $showInfo
     * @param bool $showPerPage
     * @param array $perPageOptions
     */
    public function __construct(
        $paginator,
        $elements = null,
        $showInfo = true,
        $showPerPage = false,
        $perPageOptions = [10, 25, 50, 100]
    ) {
        $this->paginator = $paginator;
        $this->elements = $elements;
        $this->showInfo = $showInfo;
        $this->showPerPage = $showPerPage;
        $this->perPageOptions = $perPageOptions;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('shared.components.data.pagination');
    }
}
