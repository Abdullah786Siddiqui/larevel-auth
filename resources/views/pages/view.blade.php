@extends('layout.app')
@section('title','view')
@section('app')
<div class="d-flex justify-content-around align-items-center gap-5">
    <h2 class="text-center">Student Information Data</h2>
    <a class="btn btn-primary" href="{{route('students.create')}}">+ Add Student</a>

</div>
    @if (session('success'))
  <div class="alert alert-success">{{session('success')}}</div>
@endif
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Gender</th>
      <th scope="col">Field</th>
      <th scope="col">Edit</th>
      <th scope="col">Delete</th>

    </tr>
  </thead>
  <tbody>

    @forelse ($students as $student)
      <tr>
      <td>{{$student->id}}</td>
      <td>{{$student->name}}</td>
      <td>{{$student->email}}</td>
      <td>{{$student->gender}}</td>
      <td>{{$student->field}}</td>
      <td><a href="{{route('students.edit', $student->id ) }}" class="btn btn-success">Edit</a></td>
      <td><form action="{{route('students.destroy',$student->id)}} " method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
        
      </form></td>

    </tr>
    @empty
    <p>Student not Found</p>  
    @endforelse
    
   
  </tbody>
</table>
@endsection