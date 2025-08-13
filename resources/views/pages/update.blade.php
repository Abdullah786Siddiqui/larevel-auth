@extends('layout.app')
@section('title','update')
@section('app')
<h2 class="text-center">Student Information form</h2>

    <form method="POST" action="{{route('students.update', $student->id)}}" >
      @csrf
      @method('PUT')
         <div class="mb-3">
    <label  class="form-label">Name</label>
    <input type="text" class="form-control" value="{{$student->name}}" name="name">
  </div>
  <div class="mb-3">
    <label  class="form-label">Email address</label>
    <input type="email" class="form-control" value="{{$student->email}}" name="email">
  </div>
 <div class="mb-3">
     <select class="form-select" name="field"  aria-label="Default select example">
  <option selected hidden>Select your Field</option>
  <option value="BSSE" {{$student->field === 'BSSE' ? 'selected' : ''}}>BSSE</option>
  <option value="BBA" {{$student->field === 'BBA' ? 'selected' : ''}}>BBA</option>
  <option value="MBBS" {{$student->field === 'MBBS' ? 'selected' : ''}}>MBBS</option>
</select>
 </div>
<div class="mb-3">
<div class="form-check">
  <input class="form-check-input" type="radio" value="Male" name="gender"  {{$student->gender === 'Male' ? 'checked' : ''}}>
  <label class="form-check-label" >
    Male
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" value="Female" name="gender">
  <label class="form-check-label" {{$student->gender === 'Female' ? 'checked' : ''}}>
    Female
  </label>
</div>
</div>
  <button type="submit" class="btn btn-primary w-100  fw-semibold">Submit</button>
</form>
@endsection 
