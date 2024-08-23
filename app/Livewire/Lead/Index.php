<?php

namespace App\Livewire\Lead;

use App\Models\Lead;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $query = '';

    public function render()
    {
        return view('livewire.lead.index', [
            'leads' => Lead::search($this->query)->paginate(15)
        ]);
    }
}
