<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\{ImportData,EventDetail};
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCertificateMail;
use PDF;

class SendCertificateEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $participantIds;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($participantIds)
    {
        $this->participantIds = $participantIds;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $participants = ImportData::whereIn('id', $this->participantIds)->get();
        $participantCount = count($participants);

    for ($i = 0; $i < $participantCount; $i++) {
        $participant = $participants[$i];

        $data = [
            'email' => env('MAIL_USERNAME'),
            'title' => 'From Alkhidmat Foundation',
            'content' => 'This is a demo please download the certificate',
        ];

        $data['certificateId'] = $participant->id;




        Mail::to($participant->email)->send(new SendCertificateMail($data));

        $participant->update(['certificate_status' => 'Sent']);
    }

}
}
