@extends('layouts.app')

@section('content')
<h2>Course Details</h2>
<div class="card">
    <p><strong>Code:</strong> {{ $course->course_code }}</p>
    <p><strong>Description:</strong> {{ $course->course_desc }}</p>
    @if($course->photo)
        <img src="{{ asset('storage/'.$course->photo) }}" alt="" style="max-width:300px">
    @endif
    <p><a href="{{ route('courses.index') }}">Back</a></p>
</div>
@endsection
