<?php

namespace App\Services;

use App\Mail\BookingReminderMail;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class BookingReminderService
{
    public function sendTomorrowReminder(Booking $booking): bool
    {
        $booking->loadMissing(['user', 'child', 'service', 'schedule.midwife']);

        if (!$booking->user?->email || !$this->isTomorrowBooking($booking)) {
            return false;
        }

        if ($booking->reminder_sent_at) {
            return false;
        }

        Mail::to($booking->user->email)->send(new BookingReminderMail($booking));

        $booking->forceFill([
            'reminder_sent_at' => now(),
        ])->save();

        return true;
    }

    public function isTomorrowBooking(Booking $booking): bool
    {
        return $booking->schedule?->date?->isSameDay(Carbon::tomorrow()) ?? false;
    }
}