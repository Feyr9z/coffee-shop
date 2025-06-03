<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Textarea extends Component
{
    public function __construct(
        public string $name,
        public ?string $id = null,
        public ?string $class = '',
        public bool $required = false
    ) {
    }

    public function render()
    {
        return view('components.textarea');
    }
}
