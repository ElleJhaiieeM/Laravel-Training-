@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">Add Course</a>
</div>

<div class="card">
    @if($all->isEmpty())
        <p>No courses yet.</p>
    @else
        <table width="100%" cellpadding="8">
            <thead>
                <tr><th>Code</th><th>Description</th><th>Photo</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($all as $course)
                <tr>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->course_desc }}</td>
                    <td>
                        @if($course->photo)
                            <img class="thumb" src="{{ asset('storage/'.$course->photo) }}" alt="">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a> |
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
