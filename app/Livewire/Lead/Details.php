<?php

namespace App\Livewire\Lead;

use App\Models\Lead;
use Livewire\Component;

class Details extends Component
{
    public Lead $lead;
    public $previousLead;
    public $nextLead;

    public function mount()
    {
        $this->previousLead = Lead::where('id', '<', $this->lead->id)->orderBy('id', 'desc')->first()?->id;
        $this->nextLead = Lead::where('id', '>', $this->lead->id)->orderBy('id')->first()?->id;
    }

    public function render()
    {
        return view('livewire.lead.details');
    }
}
