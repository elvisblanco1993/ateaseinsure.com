<?php

namespace App\Livewire;

use App\Models\Lead;
use Livewire\Component;

class QuoteForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $subject;
    public $details;
    public $request_type;
    public $insurance_type;
    public $availability;

    public $complete = false;

    public function render()
    {
        $this->complete = session('success') && session('success') === 1 ? true : false;
        if ($this->complete) {
            session()->flush();
        }
        return view('livewire.quote-form');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email:rfs,dns|unique:leads,email',
            'phone' => 'required|string',
            'subject' => 'required|string|unique:leads,subject',
            'request_type' => 'required',
            'insurance_type' => 'required',
        ]);

        Lead::updateOrCreate(
            [
                'email' => $this->email,
                'subject' => $this->subject,
            ], [
                'name' => $this->name,
                'phone' => $this->phone,
            ]
        );

        session(['success' => 1]);
        $this->redirect(url()->previous(), navigate: true);
    }
}
