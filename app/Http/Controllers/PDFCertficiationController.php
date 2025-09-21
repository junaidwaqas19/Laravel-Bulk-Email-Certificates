<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImportData;
use PDF;
class PDFCertficiationController extends Controller
{
    public function downloadCertficiate($user_id){
        
      $user = ImportData::where('user_id',$user_id)->first();
      
        $data = [
            'template_code' => $user->eventDetail->eventTemplate->template_code,
            'name' => $user->name,
            'email' => $user->email,
        ];

        $pdf = PDF::loadView('pdf.certificate', $data);
        return $pdf->download('pdf.certificate');

    }
}
