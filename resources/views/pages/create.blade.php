@extends('layout.app')
@section('title','create')
@section('app')
<h2 class="text-center">Student Information form</h2>

    <form method="POST" action="{{route('students.store')}}">
      @csrf
         <div class="mb-3">
    <label  class="form-label">Name</label>
    <input type="text" class="form-control" name="name">
   @error('name')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
  </div>

  <div class="mb-3">
    <label  class="form-label">Email address</label>
    <input type="email" class="form-control" name="email">
     @error('email')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
  </div>
 <div class="mb-3">
     <select class="form-select" name="field" aria-label="Default select example">
  <option selected hidden>Select your Field</option>
  <option value="BSSE">BSSE</option>
  <option value="BBA">BBA</option>
  <option value="MBBS">MBBS</option>
</select>
 @error('field')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
 </div>
 
<div class="mb-3">
<div class="form-check">
  <input class="form-check-input" type="radio" value="Male" name="gender">
  <label class="form-check-label" >
    Male
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" value="Female" name="gender">
  <label class="form-check-label" >
    Female
  </label>
</div>
 @error('gender')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
</div>
  <button type="submit" class="btn btn-primary w-100  fw-semibold">Submit</button>
</form>
@endsection 
