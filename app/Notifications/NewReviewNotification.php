<?php

namespace App\Notifications;


use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    use Queueable;

    protected $review;

    public function __construct(Review $review)
    {
        $this->review = $review;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'review_id' => $this->review->id,
            'listing_name' => $this->review->listing->name,
            'rating' => $this->review->rating,
            'reviewer_name' => $this->review->user->name,
        ];
    }
}
