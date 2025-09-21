@extends('Admin.layout.app')

@section('content')
<div class="row mx-6">
    <div class="col-lg-12 d-flex justify-content-between">
        <h4 class="mx-4 text">Event List</h4>
        <a href="{{ route('eventDetail.create') }}" class="btn btn-light mx-4">Create</a>
    </div>
</div>
<div class="row mx-1 mt-4">
    <div class="col-lg-12 col-xl-12">
        <table class="table table-responsive table-sm text-sm">
            <thead style="background:#bababa">
                <tr>
                    <th>Name</th>
                    <th>Event Template</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Ready To Mail</th>
                    <th colspan="3">Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop through your events data and display them in the table -->
                @foreach($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->eventTemplate->name }}</td>
                    <td>{{ $event->start_date }}</td>
                    <td>{{ $event->end_date }}</td>
                    <td>{{ $event->event_status }}</td>
                    <td class="d-flex justify-between" colspan="3">{{ $event->ready_mail }}</td>
                    {{-- <td>{{ $event->status }}</td> --}}
                                        <td>
                        <!-- Add action buttons here, e.g., edit, delete, etc. -->
                        <a  href="{{ route('eventDetail.edit', $event->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <!-- Add delete form if needed -->
                        <form action="{{ route('eventDetail.destroy', $event->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
                        </form>


                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
