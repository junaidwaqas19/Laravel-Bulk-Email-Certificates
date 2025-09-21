<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ConstantContactService;
use Illuminate\Http\Request;
use App\Models\{ImportData,EventDetail};
use App\Mail\SendCertificateMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Bus;
use App\Jobs\SendCertificateEmailJob;

class EmailController extends Controller
{

    public function sendEmailWithAttachment(Request $request)
    {
        set_time_limit(0); // Unlimited execution time
        ini_set('memory_limit', '-1'); // Increase memory limit to 512MB


        $participantIds = ImportData::where('event_detail_id', $request->input('event_detail_id'))
        ->pluck('id')
        ->toArray();

        ImportData::whereIn('id', $participantIds)->chunk(100, function ($participants) {
            $participantIds = $participants->pluck('id')->toArray();

            SendCertificateEmailJob::dispatch($participantIds);
        });

      return redirect()->back();
    }



}
