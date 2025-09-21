@extends('Admin.layout.app')

@section('content')
    <div class="row mx-4 mt-4">
        <div class="col-lg-12 col-xl-12">
            <table class="table table-responsive">
                <thead>
                    <th>Event Name</th>
                    <th>Email</th>
                    <th>Certificate Status</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($eventDetails as $event)
                        <tr>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->email }}</td>
                            <td >
                                @if( $event->certificate_status === 'pending')
                                <span class="badge bg-danger text-capitalize"> {{ $event->certificate_status }}</span>
                            @else
                                <span class="badge bg-success text-capitalize"> {{ $event->certificate_status }}</span>
                            @endif



                               </td>
                            <td>
                                     @if ($event->certificate_status == 'Pending')
                                        <form action="{{ route('send.email', ['participantId' => $event->id, 'eventDetailId' => $event->event_detail_id]) }}" method="POST">

                                            @csrf
                                            <button type="submit" class="btn btn-primary">Send Email</button>
                                        </form>
                                    @endif
                            </td>
                            <!-- Add other columns as needed -->
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
