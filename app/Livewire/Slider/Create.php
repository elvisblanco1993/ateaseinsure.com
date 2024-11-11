<?php

namespace App\Livewire\Slider;

use App\Models\Slider;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $modal;

    public $background;

    public $title;

    public $subtitle;

    public $primary_btn_label;

    public $primary_btn_link;

    public $secondary_btn_label;

    public $secondary_btn_link;

    public function render()
    {
        return view('livewire.slider.create');
    }

    public function save()
    {
        $validated = $this->validate([
            'background' => 'required|image|mimes:webp,png,jpg|max:1024',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'primary_btn_label' => 'nullable|string|max:30',
            'primary_btn_link' => 'nullable|active_url',
            'secondary_btn_label' => 'nullable|string|max:30',
            'secondary_btn_link' => 'nullable|active_url',
        ]);

        Slider::create([
            'bg_url' => $this->background->storePublicly('slides'),
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'first_btn' => json_encode([
                'label' => $this->primary_btn_label,
                'link' => $this->primary_btn_link]),
            'second_btn' => json_encode([
                'label' => $this->secondary_btn_label,
                'link' => $this->secondary_btn_link]),
            'order' => Slider::count() + 1,
        ]);

        session()->flash('flash.banner', 'Slide successfully added!');
        session()->flash('flash.bannerStyle', 'success');
        $this->redirect(url()->previous(), navigate: true);
    }
}
