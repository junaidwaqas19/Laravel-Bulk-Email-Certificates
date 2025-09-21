@extends('Admin.layout.app')
@section('content')
<div class="container-fluid">
    <div class="row m-1">
        <div class="col-lg-12">
            <div class="addEvenSection">
                <div class="addEvenHead">
                    {{ isset($eventTemplate) ? 'Update' : 'Add' }} Certificate Template
                </div>
                <div class="addEvenBox">
                    <form class="user" action="{{ isset($eventTemplate) ? route('eventTemplate.update', $eventTemplate->id) : route('eventTemplate.store') }}" method="POST">
                        @csrf
                        @if(isset($eventTemplate))
                            @method('PUT')
                        @endif
                        <div class="form-group my-3">
                            @if(isset($eventTemplate))
                                <input type="hidden" name="id" value="{{ $eventTemplate->id }}">
                            @endif
                            <label for="EventTemplates_name">Name:</label>
                            <input type="text" class="form-control form-control-user" name="name" placeholder="Enter Certificate Template Name" value="{{ isset($eventTemplate) ? $eventTemplate->name : '' }}">
                            @error('name')
                                <label for="EventTemplates_name">Enter Template Code:</label>
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <label for="code_description">Certificate Template Code:</label>
                            <textarea class="form-control form-control-user" name="template_code" rows="10" cols="80"placeholder="Enter EventTemplate Description...">
                            @if (!empty($eventTemplate))
                                    {!! $eventTemplate->template_code !!}
                            @endif

                            </textarea>
                            @error('template_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="submit">{{ isset($eventTemplate) ? 'Update' : 'Add' }} Certificate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


