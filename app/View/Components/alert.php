<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class alert extends Component
{
    /**
     * Create a new component instance.
     */
    public $class;
    public $message;
    public $title;

    public function __construct(string $class, string $title ,string $message)
    {
        $this->class = $class;
        $this->title = $title;
        $this->message = $message;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert',[
            'class' => $this->class,
            'message' => $this->message,
            'title' => $this->title,
        ]);
    }
}
