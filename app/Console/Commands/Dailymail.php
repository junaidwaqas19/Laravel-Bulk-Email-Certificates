<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{EventDetail,ImportData};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCertificateMail;
use PDF;

class Dailymail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dailytask:sendmail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send certificate to all users';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $participants = DB::table('import_data')
        ->join('event_details', 'import_data.event_detail_id', '=', 'event_details.id')
        ->where('event_details.event_status', 'in-Complete')
        ->where('event_details.ready_mail', 'Active')
        ->where('import_data.certificate_status', 'Pending')
        ->select('import_data.*')
        ->take(10) // Limit to 70 participants
        ->get();

        $eventDetailParticipantCounts = DB::select("
                SELECT event_details.id, COUNT(import_data.id) AS total_participants
                FROM event_details
                JOIN import_data ON event_details.id = import_data.event_detail_id
                WHERE event_details.event_status = 'in-complete'
                AND event_details.ready_mail = 'Active'
                GROUP BY event_details.id
            ");

            $event = (int)$eventDetailParticipantCounts[0]->id;
            $totalUsers = (int)$eventDetailParticipantCounts[0]->total_participants;
            // dd(ImportData::where('event_detail_id',$event)->where('certificate_status', 'Sent')->count());
                    $eventDetail = EventDetail::find($event);
                    $participantsSentCount = 0; // Initialize the count of sent participants
                    $participantCount =count($participants);
                    for ($i = 0; $i < $participantCount; $i++) {
                        $participant = $participants[$i];
                        $pdfData = [
                            'event_slug' => $eventDetail->eventTemplate->slug_name,
                            'event_name' => $eventDetail->name,
                            'name'       => $participant->name,
                            'pemail'     => $participant->email,
                        ];


                      $pdf = PDF::loadView('pdf.certificate', $pdfData);

                        $data = [
                            'user_id'    => $participant->user_id,
                            'email'      => env('MAIL_USERNAME'),
                            'title'      => 'From Alkhidmat Foundation',
                            'content'    => 'This is a demo please download the certificate',
                        ];

                        $data['certificateId'] = $participant->id;
                        $data['pdf'] = $pdf;
                        Mail::to($participant->email)->send(new SendCertificateMail($data));

                        $id=ImportData::findOrfail($participant->id)->update(['certificate_status' => 'Sent']);


                         $tp = ImportData::where('event_detail_id',$event)->where('certificate_status', 'Sent')->count();
                        //  dd($tp);
                        // Check if all participants' certificates are sent
                        if ( $tp === $totalUsers) {
                            // Update the event status to 'complete'

                            EventDetail::where('ready_mail','Active')->update(['event_status' => 'complete']);
                        }
                    }




        return Command::SUCCESS;
    }
    
//     public function handle()
// {
//     // Retrieve participants with eager loading
//     $participants = ImportData::with('eventDetail')
//         ->whereHas('eventDetail', function ($query) {
//             $query->where('event_status', 'in-complete')
//                   ->where('ready_mail', 'Active');
//         })
//         ->where('certificate_status', 'Pending')
//         ->take(10)
//         ->get();

//     $totalUsers = $participants->count();

//     foreach ($participants as $participant) {
//         // Generate PDF
//         $pdfData = [
//             'event_slug' => $participant->eventDetail->eventTemplate->slug_name,
//             'event_name' => $participant->eventDetail->name,
//             'name'       => $participant->name,
//             'pemail'     => $participant->email,
//         ];
//         $pdf = PDF::loadView('pdf.certificate', $pdfData);

//         // Send email
//         $data = [
//             'user_id'    => $participant->user_id,
//             'email'      => config('mail.username'), // Access email from config
//             'title'      => 'From Alkhidmat Foundation',
//             'content'    => 'This is a demo please download the certificate',
//         ];
//         $data['certificateId'] = $participant->id;
//         $data['pdf'] = $pdf;
//         Mail::to($participant->email)->send(new SendCertificateMail($data));

//         // Update certificate_status
//         $participant->update(['certificate_status' => 'Sent']);
//     }

//     // Check if all certificates are sent and update event status
//     $event = $participants->first()->eventDetail;
//     $sentCount = $event->importData()->where('certificate_status', 'Sent')->count();

//     if ($sentCount === $totalUsers) {
//         $event->update(['event_status' => 'complete']);
//     }

//     return Command::SUCCESS;
// }

}
