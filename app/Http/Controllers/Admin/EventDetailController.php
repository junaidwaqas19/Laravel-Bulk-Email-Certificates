<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventDetail;
use App\Models\EventTemplate;
use Illuminate\Support\Facades\File;

class EventDetailController extends Controller
{
public function toggle($eventDetailId)
{
    try {
        $eventDetail = EventDetail::findOrFail($eventDetailId);
        $newStatus = $eventDetail->ready_mail === 'Active' ? 'Inactive' : 'Active';

        $eventDetail->update(['ready_mail' => $newStatus]);
        
        
        $path = resource_path('views/pdf/certificiate.blade.php');
        
        if(!empty($path)){
            File::delete($path);
        }
        
         
        
        
        // create View Content
        if($eventDetail->ready_mail=='Active' && $eventDetail->event_status=='in-complete'){
            
                    $viewContent = $eventDetail->eventTemplate->template_code;

                    $viewPath = resource_path('views/pdf/certificiate.blade.php');

                    File::put($viewPath, $viewContent);   
            
        }
         
       
        return redirect()->back()->with('success', 'Ready Mail status updated successfully.');
    } catch (\Exception $e) {
        // Handle exceptions and errors 
      
        return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    }
}



}
