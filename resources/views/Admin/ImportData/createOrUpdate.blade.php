@extends('Admin.layout.app')

@section('content')
<div class="container-fluid">
    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Import Data
                </div>
                <div class="card-body">
                    <form action="{{ route('import.data') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="event_detail_id">Select EventDetail:</label>
                            <select class="form-control" name="event_detail_id" id="event_detail_id">
                                @foreach ($eventDetails as $eventDetail)
                                    <option value="{{ $eventDetail->id }}">{{ $eventDetail->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="csv_file">Upload CSV File:</label>
                            <input type="file" class="form-control" name="csv_file" id="csv_file">
                        </div>
                        <button type="submit" class="btn btn-primary">Import Data</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
