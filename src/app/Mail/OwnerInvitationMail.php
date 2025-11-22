<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Owner;

class OwnerInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $owner;
    public $tempPassword;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Owner $owner, $tempPassword)
    {
        $this->owner = $owner;
        $this->tempPassword = $tempPassword;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('【ShopReserve】店舗代表者アカウントのご案内')
                    ->view('emails.owner_invitation')
                    ->with([
                        'ownerName' => $this->owner->name,
                        'tempPassword' => $this->tempPassword,
                    ]);
    }
}
