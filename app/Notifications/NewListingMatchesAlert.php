<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Notifications\Notification;

class NewListingMatchesAlert extends Notification
{
    public function __construct(private Listing $listing) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'listing_id' => $this->listing->id,
            'make' => $this->listing->make,
            'model' => $this->listing->model,
            'year' => $this->listing->year,
            'price' => $this->listing->price,
            'url' => route('listings.show', $this->listing),
        ];
    }
}
