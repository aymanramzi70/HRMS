<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DashboardCard extends Component
{
    // قم بتعريف المتغيرات كخصائص عامة (public properties)
    public $title;
    public $value;
    public $icon;

    /**
     * Create a new component instance.
     */
    public function __construct($title, $value, $icon) // <--- أضف هذا الـ constructor
    {
        $this->title = $title;
        $this->value = $value;
        $this->icon = $icon;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard-card');
    }
}
// namespace App\View\Components;

// use Closure;
// use Illuminate\Contracts\View\View;
// use Illuminate\View\Component;

// class DashboardCard extends Component
// {
//     /**
//      * Create a new component instance.
//      */
//     public function __construct()
//     {
//         //
//     }

//     /**
//      * Get the view / contents that represent the component.
//      */
//     public function render(): View|Closure|string
//     {
//         return view('components.dashboard-card');
//     }
// }
