<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    use Queueable;

    protected $review;

    public function __construct(Review $review)
    {
        $this->review = $review;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Review Submitted')
            ->greeting('Hello Admin!')
            ->line('A new review has been submitted.')
            ->line('Book: ' . $this->review->book->title)
            ->line('Reviewer: ' . $this->review->user->name)
            ->line('Rating: ' . $this->review->rating . ' stars')
            ->line('Comment: ' . ($this->review->comment ?: 'No comment provided'))
            ->action('View Book', route('books.show', $this->review->book));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'review_id' => $this->review->id,
            'book_title' => $this->review->book->title,
            'reviewer_name' => $this->review->user->name,
            'rating' => $this->review->rating,
        ];
    }
}