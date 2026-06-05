@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    @if ($message = Session::get('success'))
        <div>
            <p>{{ $message }}</p>
        </div>
    @endif

    @if (count($courses) > 0)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Course Code</th>
                <th>Course Title</th>
                <th>Instructor</th>
                <th>Description</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->course_title }}</td>
                    <td>{{ $course->instructor }}</td>
                    <td>{{ $course->description }}</td>
                    <td>
                        @if ($course->image)
                            <img src="{{ asset('images/' . $course->image) }}" width="50" height="50">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('courses.show', $course->id) }}"><i class="fa-solid fa-eye"></i> View</a> |
                        <a href="{{ route('courses.edit', $course->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a> |
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No courses found.</p>
    @endif
@endsection
