<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BookingReminderService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendBookingReminderEmails extends Command
{
    protected $signature = 'app:send-booking-reminder-emails';

    protected $description = 'Send booking reminder emails for appointments scheduled tomorrow';

    public function handle(BookingReminderService $reminderService): int
    {
        $targetDate = Carbon::tomorrow()->toDateString();

        $bookings = Booking::query()
            ->with(['user', 'child', 'service', 'schedule.midwife'])
            ->whereNull('reminder_sent_at')
            ->whereNotIn('status', ['canceled', 'completed', 'declined'])
            ->whereHas('schedule', function ($query) use ($targetDate) {
                $query->whereDate('date', $targetDate);
            })
            ->orderBy('id')
            ->get();

        $sentCount = 0;

        foreach ($bookings as $booking) {
            if (!$reminderService->sendTomorrowReminder($booking)) {
                continue;
            }

            $sentCount++;
            $this->info(sprintf(
                'Sent booking reminder email to %s for booking #%d',
                $booking->user?->email ?? '-',
                $booking->id
            ));
        }

        $this->info('Total booking reminder emails sent: ' . $sentCount);

        return self::SUCCESS;
    }
}