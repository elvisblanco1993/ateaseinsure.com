<?php

namespace App\Observers;

use App\Mail\LeadCreated;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadObserver
{
    /**
     * Handle the Lead "created" event.
     */
    public function created(Lead $lead): void
    {
        Mail::to(config('internal.recipient.mailto'))->queue(new LeadCreated($lead));
    }
}
