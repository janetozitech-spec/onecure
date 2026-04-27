<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BinaryInfo extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public $parent = '',
        public $parentPosition = '',
        public $user = '',
        public $position = '',
        public $isMoreIcon = 'false',
        public $newPageLocationClase = '',
        public $treePosition = ''
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.binary-info');
    }
}
