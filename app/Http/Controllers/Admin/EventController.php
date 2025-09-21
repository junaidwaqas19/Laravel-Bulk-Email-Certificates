<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{EventDetail,EventTemplate};

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {     $events = EventDetail::all();
        return view('Admin.events.index',compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $eventTemplates = EventTemplate::all();

        return view('Admin.events.createOrUpdate',compact('eventTemplates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
             // Validate the input
        // $request->validate([
        //     // Add validation rules here
        // ]);
                // dd($request->all());
        // Create the event in the database
        EventDetail::create([
            'name' => $request->name,
            'slug_name' => \Str::slug($request->name),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'event_status' => 'in-complete',
            'ready_mail'   => 'Deactivate',
            'event_template_id' => $request->event_template_id,
        ]);

        return redirect()->route('eventDetail.index')->with('success', 'Event created successfully!');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {   $event= EventDetail::find($id);
        $eventTemplates = EventTemplate::all();
        return view('Admin.events.createOrUpdate', compact('event', 'eventTemplates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        EventDetail::findOrfail($id)->update([
            'name' => $request->name,
             'slug_name' => \Str::slug($request->name),                       
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'event_template_id' => $request->event_template_id,
        ]);

        return redirect()->route('eventDetail.index')->with('success', 'Event created successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $event = EventDetail::findOrfail($id);
        // Delete the event from the database
        $event->delete();

        return redirect()->route('eventDetail.index')->with('success', 'Event deleted successfully!');
    }
}
