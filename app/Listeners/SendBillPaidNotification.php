<?php

namespace App\Listeners;

use App\Events\BillPaid;
use App\Mail\BillPaidMail;
use Illuminate\Support\Facades\Mail;

class SendBillPaidNotification
{
    public function handle(BillPaid $event): void
    {
        $bill = $event->bill;

        $houseOwner = $bill->flat->building->houseOwner;
        Mail::to($houseOwner->email)->send(new BillPaidMail($bill));
    }
}
