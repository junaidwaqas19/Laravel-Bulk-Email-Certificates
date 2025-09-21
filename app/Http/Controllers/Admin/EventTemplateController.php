<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventTemplate;
use Illuminate\Support\Facades\File;


class EventTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $eventTemplates = EventTemplate::all();
        return view('Admin.EventTemplate.index',compact('eventTemplates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Admin.EventTemplate.createOrUpdate');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $request->validate([
            'name' => 'required',
            // 'slug_name' => \Str::slug($request->name),
            'template_code' => 'required',
        ]);

        // EventTemplate::create($request->all());

        $slugName = \Str::slug($request->name);

        EventTemplate::insert([
            'name' => $request->name,
            'slug_name' =>  $slugName,
            'template_code' => $request->template_code,

        ]);

         $viewContent = $request->template_code;

        //  $viewPath = resource_path('views/pdf_template/' . $slugName . '.blade.php');

        //  File::put($viewPath, $viewContent);


        return redirect()->route('eventTemplate.index')
            ->with('success', 'Event template created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('eventTemplate.show', compact('eventTemplate'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(EventTemplate $eventTemplate)
    {
        return view('Admin.EventTemplate.createOrUpdate', compact('eventTemplate'));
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
        $request->validate([
            'name' => 'required',
            'template_code' => 'required',
        ]);

        $eventTemplate = EventTemplate::findOrFail($id); // Retrieve the event template from the database

        // Update the event template with the new data from the request
        $eventTemplate->update([
            'name' => $request->input('name'),
            'slug_name' => \Str::slug($request->name),
            'template_code' => $request->input('template_code'),
        ]);

        return redirect()->route('eventTemplate.index');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

       $eventTem=EventTemplate::findOrfail($id);
    //   $viewPath = resource_path('views/pdf_template/' . $eventTem->slug_name . '.blade.php');
        // File::delete($viewPath);
        $eventTem->delete();
        return redirect()->route('eventTemplate.index')
            ->with('success', 'Event template deleted successfully.');
    }
}
