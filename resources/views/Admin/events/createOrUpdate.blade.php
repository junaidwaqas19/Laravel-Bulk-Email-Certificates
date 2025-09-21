@extends('Admin.layout.app')

@section('content')
<div class="container-fluid">
    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{ isset($event) ? 'Update' : 'Add' }} Event
                </div>
                <div class="card-body">
                    <form action="{{ isset($event) ? route('eventDetail.update', $event->id) : route('eventDetail.store') }}" method="POST">
                        @csrf
                        @if(isset($event))
                            @method('PUT')
                        @endif

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ isset($event) ? $event->name : '' }}" required>
                        </div>



                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="{{ isset($event) ? $event->start_date : '' }}" required>
                        </div>

                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="{{ isset($event) ? $event->end_date : '' }}" required>
                        </div>

                        <div class="form-group">
                            <label for="event_template_id">Event Template</label>
                            <select class="form-control" name="event_template_id" required>
                                @foreach ($eventTemplates as $eventTemplate)
                                    <option value="{{ $eventTemplate->id }}" {{ isset($event) && $event->event_template_id === $eventTemplate->id ? 'selected' : '' }}>
                                        {{ $eventTemplate->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">{{ isset($event) ? 'Update' : 'Add' }} Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
