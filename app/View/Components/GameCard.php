<?php

namespace App\View\Components;

use Illuminate\View\Component;

class GameCard extends Component
{
    public $title;
    public $description;
    public $image;
    public $slug;

    public function __construct($title, $description, $image, $slug)
    {
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->slug = $slug;
    }

    public function render()
    {
        return view('components.game-card');
    }
}