@extends('layout.app')
@section('title','create')
@section('app')
<h2 class="text-center">Student Management System</h2>
<div class="d-flex justify-content-center gap-2 mt-2">
    <a href="{{route('students.create')}}" class="btn btn-primary w-25">Create</a>
    <a href="{{route('students.index')}}" class="btn btn-primary w-25">View</a>
</div>
@endsection 
