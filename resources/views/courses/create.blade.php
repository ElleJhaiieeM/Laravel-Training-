@extends('layouts.app')

@section('content')
<h2>Add Course</h2>

@if($errors->any())
  <div style="background:#f8d7da;padding:8px;margin-bottom:8px">
    <ul style="margin:0;padding-left:18px">
    @foreach($errors->all() as $err)
      <li>{{ $err }}</li>
    @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data" class="card">
    @csrf
    <div>
        <label>Course Code</label><br>
        <input name="course_code" type="text" value="{{ old('course_code') }}" required maxlength="100">
    </div>
    <div>
        <label>Course Description</label><br>
        <input name="course_desc" type="text" value="{{ old('course_desc') }}" required>
    </div>
    <div>
        <label>Photo</label><br>
        <input name="photo" type="file" accept="image/*">
    </div>
    <div style="margin-top:8px">
        <button type="submit">Save Course</button>
        <a href="{{ route('courses.index') }}">Cancel</a>
    </div>
</form>
@endsection
