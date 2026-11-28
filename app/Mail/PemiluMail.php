<?php
namespace App\Mail;

use App\Services\PemiluSettingService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PemiluMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $tahun;


    /**
     * Create a new message instance.
     *
     * @param  array  $details
     * @return void
     */
    public function __construct(array $details)
    {
        $this->details = $details;
        $this->tahun = app(PemiluSettingService::class)->getSettings()['tahun'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config('mail.from.address'), 'HIMATIF')
                    ->subject('Token Pemilihan | Pemilu HIMATIF ' . $this->tahun)
                    ->view('emails.pemilu')
                    ->text('emails.pemilu_plain');
    }
}
