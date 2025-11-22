<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Reservation;
use App\Mail\ReminderEmail;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails at 8:00 JST for today reservations';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::now('Asia/Tokyo')->toDateString();

        // 当日予約の人のみ全員取得
        $reservations = Reservation::with(['user', 'shop'])
            ->whereDate('reservation_date', $today)
            ->get();

        // 送った人数をカウント
        $sent = 0;

        foreach ($reservations as $reservation) {
            // 予約にUser_idない人は飛ばす
            if (!$reservation->user) continue;

            Mail::to($reservation->user->email)
                ->send(new ReminderEmail($reservation));

            $sent++;
        }

        $this->info("Reminders sent: {$sent}");
        return Command::SUCCESS;

    }
}
