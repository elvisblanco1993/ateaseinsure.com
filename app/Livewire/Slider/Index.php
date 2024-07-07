<?php

namespace App\Livewire\Slider;

use App\Models\Slider;
use Laravel\Jetstream\InteractsWithBanner;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithBanner;

    public function render()
    {
        return view('livewire.slider.index', [
            'slides' => Slider::orderBy('order')->paginate(10)
        ]);
    }

    public function updateSlidesOrder($orderedIds)
    {
        foreach ($orderedIds as $item) {
            Slider::findOrFail($item['value'])->update(['order' => $item['order']]);
        }
        // $this->banner('Slides order updated!');
        // $this->redirect(url()->previous(), navigate: true);
    }
}
