<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{ImportData,EventTemplate,EventDetail};
use App\Mail\SendCertificateMail;
use Illuminate\Support\Facades\Mail;
use PDF;

class EventCertificateController extends Controller
{
   public function showEventRecord(Request $request)
        {
            $eventDetailId = $request->query('event_detail_id');
            $eventDetails = ImportData::where('event_detail_id', $eventDetailId)->get();

            return view('Admin.EventParticpant.index',compact('eventDetails'));
        }


        public function sendEmail($participantId, $eventDetailId)
        {
            $pus = ImportData::find($participantId);
            $ti = EventDetail::find($eventDetailId);
            $temp = EventTemplate::find($ti->event_template_id);

            $pdfData = [
                                'event_slug' => $temp->slug_name,
                                'event_name' => $ti->name,
                                'name'       => $pus->name,
                                'pemail'     => $temp->email,
                            ];


            $pdf = PDF::loadView('pdf.certificate', $pdfData);




                        $data = [
                          'user_id' => $pus->user_id,
                          'email' => env('MAIL_USERNAME'),
                          'title' => 'From Alkhidmat Foundation',
                          'content' => 'This is a demo please download the certificate',
                        ];

                        $data['certificateId'] = $pus->id;
                        $data['pdf'] = $pdf;



            // Replace MAIL_USERNAME with the correct recipient email address.
            Mail::to($pus->email)->send(new SendCertificateMail($data));

            // Update the certificate_status to 'Sent' after successfully sending the email
            $pus->update(['certificate_status' => 'Sent']);

            return redirect()->back();
        }


}

