
@extends('Admin.layout.app')
@section('content')
 <div class="row mx-6">
    <div class="col-lg-12 d-flex justify-content-between ">

            <h4 class="mx-4 text">Import Data</h4>

            <a href="{{ route('import.form') }}" class="btn btn-light mx-4">Create</a>

    </div>
 </div>
 <div class="row mx-4 mt-4">
    <div class="col-lg-12 col-xl-12">
     <table class="table table-responsive text-dark">
         <thead>
             <th>Event Name</th>
             <th>Total Particpate</th>
             <th>Certficate Pending</th>
             <th>Certificate Send</th>
             <th>Staus</th>
             <th>Ready To Mail</th>
             <th>Action</th>
         </thead>
         <tbody>

            @foreach ($eventDetails as $ed)
            <tr>
                <td>{{ $ed->name }}</td>
                <td>{{ $ed->participant_count }}</td>
                <td>{{ $ed->importData()->where('certificate_status', 'pending')->count() }}</td>
                <td>{{ $ed->importData()->where('certificate_status', 'Sent')->count() }}</td>
                <td>
                    @if($ed->importData()->count() ===  $ed->importData()->where('certificate_status', 'Sent')->count() )
                        <span class="badge bg-success">Completed</span>
                    @else
                       <span class="badge bg-danger">In Completed</span>
                    @endif
                </td>

                <td >{{ $ed->ready_mail }}</td>
                <td class="d-flex justify-content-between" colspan="3">
                    <a href="{{ route('showEventRecord', ['event_detail_id' => $ed->id]) }}" class="btn btn-primary">View Record</a>
                    {{-- <form action="{{ route('send.emails.with.attachment') }}" method="POST">
                        @csrf

                        <!-- Add any other form fields here if needed -->

                        <input type="hidden" name="event_detail_id" value="{{ $ed->id }}">

                        <button type="submit" class="btn btn-primary">Send Bulk Emails with Attachments</button>
                    </form> --}}

                    <a class="btn btn-sm {{($ed->ready_mail==='Active')? 'btn-success': 'btn-info'  }}" href="{{ route('ready-mail.toggle', ['eventDetail' => $ed->id]) }}" >
                            @if ($ed->ready_mail == 'Active')
                                      DeActuvate
                            @else
                                      Activate
                            @endif

                    </a>


                </td>
            </tr>
        @endforeach


         </tbody>
     </table>
    </div>
 </div>

@endsection
