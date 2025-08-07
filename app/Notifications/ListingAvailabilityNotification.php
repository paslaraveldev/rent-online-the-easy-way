<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;


class ListingAvailabilityNotification extends Notification
{ use Queueable;

    protected $listing;

    public function __construct(Listing $listing)
    {
        $this->listing = $listing;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'listing_id' => $this->listing->id,
            'listing_name' => $this->listing->name,
            'availability' => $this->listing->availability ? 'available' : 'unavailable',
        ];
    }
}
