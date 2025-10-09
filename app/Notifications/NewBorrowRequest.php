<?php

namespace App\Notifications;

use App\Models\BorrowRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBorrowRequest extends Notification
{
    use Queueable;

    public function __construct(public BorrowRequest $borrowRequest)
    {
        $this->borrowRequest = $borrowRequest->load(['book', 'user']);
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'borrow_request_id' => $this->borrowRequest->id,
            'book_id' => $this->borrowRequest->book_id,
            'book_title' => $this->borrowRequest->book->title,
            'user_id' => $this->borrowRequest->user_id,
            'user_name' => $this->borrowRequest->user->name,
            'status' => $this->borrowRequest->status,
            'requested_at' => $this->borrowRequest->created_at,
        ];
    }
}
