<?php

namespace App\Listeners;

use App\Events\BillCreated;
use App\Mail\BillCreatedMail;
use Illuminate\Support\Facades\Mail;

class SendBillCreatedNotification
{
    public function handle(BillCreated $event): void
    {
        $bill = $event->bill;

        $houseOwner = $bill->flat->building->houseOwner;
        Mail::to($houseOwner->email)->send(new BillCreatedMail($bill));

        if ($bill->flat->flat_owner_email) {
            Mail::to($bill->flat->flat_owner_email)->send(new BillCreatedMail($bill));
        }
    }
}
