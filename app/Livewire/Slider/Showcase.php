<?php

namespace App\Livewire\Slider;

use App\Models\Slider;
use Livewire\Component;

class Showcase extends Component
{
    public $slides;

    public function mount()
    {
        $this->slides = Slider::orderBy('order')->get();
    }

    public function render()
    {
        return view('livewire.slider.showcase');
    }
}
