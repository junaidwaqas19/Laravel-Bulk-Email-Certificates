@extends('Admin.layout.app')
@section('content')
 <div class="row mx-6">
    <div class="col-lg-12 d-flex justify-content-between ">

            <h4 class="mx-4 text">Template List</h4>

            <a href="{{ route('eventTemplate.create') }}" class="createBtn btn btn-light mx-4">Create</a>

    </div>
 </div>
 <div class="row mx-4 mt-4">
    <div class="col-lg-12 col-xl-12">
        <table class="table table-responsive templateTable">
            <thead>
               <th>Name</th>
               {{-- <th>Code</th> --}}

               <th>Action</th>
            </thead>
            <tbody>
              @foreach ($eventTemplates as $et)


               <tr>
                   <td>{{ $et->name }}</td>
                   {{-- <td><p>{!! substr($et->template_code, 0, 50) !!}</p> --}}
                   </td>

                   <td class="d-flex justify-around">
                     <a href="{{ route('eventTemplate.edit',$et->id) }}" class="btn btn-primary editBtn">Edit</a>
                     <a href="{{ route('eventTemplate.destroy', $et->id) }}" class="btn btn-danger deleteBtn" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $et->id }}').submit();"> Delete </a>
                     <form id="delete-form-{{ $et->id }}" action="{{ route('eventTemplate.destroy', $et->id) }}" method="POST" style="display: none;">
                         @csrf
                         @method('DELETE')
                     </form>
                   </td>
               </tr>
               @endforeach
            </tbody>
    </table>
    </div>
 </div>

@endsection
