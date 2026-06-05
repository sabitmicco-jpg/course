@extends('layouts.app')

@section('title', $course->course_title)

@section('content')
    <h1><i class="fa-solid fa-book-open"></i> {{ $course->course_title }}</h1>

    <div>
        <p><strong>Course Code:</strong> {{ $course->course_code }}</p>
        <p><strong>Instructor:</strong> {{ $course->instructor }}</p>
        <p><strong>Description:</strong> {{ $course->description }}</p>
        @if ($course->image)
            <p><strong>Image:</strong></p>
            <img src="{{ asset('images/' . $course->image) }}" width="200" height="200">
        @endif
    </div>

    <div>
        <a href="{{ route('courses.edit', $course->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a> |
        <a href="{{ route('courses.index') }}"><i class="fa-solid fa-arrow-left"></i> Back to Courses</a>
    </div>
@endsection
