<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BorrowingReturned extends Notification
{
    use Queueable;

    public function __construct(public Borrowing $borrowing)
    {
        $this->borrowing = $borrowing->load(['book', 'user']);
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'borrowing_id' => $this->borrowing->id,
            'book_id' => $this->borrowing->book_id,
            'book_title' => $this->borrowing->book->title,
            'user_id' => $this->borrowing->user_id,
            'user_name' => $this->borrowing->user->name,
            'borrow_date' => $this->borrowing->borrow_date,
            'due_date' => $this->borrowing->due_date,
            'return_date' => $this->borrowing->return_date,
        ];
    }
}
