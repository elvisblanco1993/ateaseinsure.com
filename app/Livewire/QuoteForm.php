<?php

namespace App\Livewire;

use App\Models\Lead;
use Livewire\Component;
use DutchCodingCompany\LivewireRecaptcha\ValidatesRecaptcha;
use Illuminate\Support\Facades\Log;
use Laravel\Jetstream\InteractsWithBanner;

class QuoteForm extends Component
{
    use InteractsWithBanner;

    public string $gRecaptchaResponse;

    public $name;
    public $email;
    public $phone;
    public $address;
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

    #[ValidatesRecaptcha]
    public function save()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email:rfs,dns|unique:leads,email',
            'phone' => 'required|string',
            'request_type' => 'required',
            'insurance_type' => 'required',
        ]);

        try {
            Lead::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'details' => $this->details,
                'request_type' => $this->request_type,
                'insurance_type' => $this->insurance_type,
                'availability' => $this->availability,
            ]);
            session(['success' => 1]);
        } catch (\Throwable $th) {
            Log::error($th);
        }

        $this->redirect(url()->previous(), navigate: true);
    }
}
