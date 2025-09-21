<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportVDatas;
use App\Models\EventDetail;
use Illuminate\Support\Facades\DB;

class ImportData extends Controller
{
    public function showImportData()
    {
        // Fetch EventDetail data
        $eventDetails = EventDetail::select('event_details.id', 'event_details.name','event_details.ready_mail', DB::raw('count(*) as participant_count'))
        ->join('import_data', 'event_details.id', '=', 'import_data.event_detail_id')
        ->groupBy('event_details.id', 'event_details.name','event_details.ready_mail')
        ->get();

        return view('Admin.ImportData.index',compact('eventDetails'));

    }
    public function showImportForm()
    {
        // Fetch EventDetail data
        $eventDetails = EventDetail::all();

        return view('Admin.ImportData.createOrUpdate', compact('eventDetails'));

    }

    public function import(Request $request)
    {
        // $request->validate([
        //     'csv_file' => 'required|mimes:xlsx,csv',
        //     // 'event_detail_id' => 'required', // Add validation rule for event name if required
        // ]);

        $eventName = $request->input('event_detail_id');
        $file = $request->file('csv_file');

        if ($file->getClientOriginalExtension() === 'csv') {
            // For CSV file, use CsvImport class
            Excel::import(new ImportVDatas($eventName), [$file]);
        } elseif ($file->getClientOriginalExtension() === 'xlsx') {
            // For Excel file, use ExcelImport class
            //  dd(Excel::import(new ImportVDatas($eventName), $file));
              Excel::import(new ImportVDatas($eventName), $file);
        } else {
            // Handle invalid file types here (optional)
            return redirect()->back()->with('error', 'Invalid file type. Only CSV and Excel files are allowed.');
        }

        return redirect()->route('import-data')->with('success', 'Data imported successfully.');
    }
}
