@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1><i class="fa-solid fa-plus"></i> Create New Course</h1>

    @if ($errors->any())
        <div>
            <h4>Errors:</h4>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="course_code">Course Code:</label>
            <input type="text" id="course_code" name="course_code" value="{{ old('course_code') }}" required>
        </div>
        <br>

        <div>
            <label for="course_title">Course Title:</label>
            <input type="text" id="course_title" name="course_title" value="{{ old('course_title') }}" required>
        </div>
        <br>
        <div>
            <label for="instructor">Instructor:</label>
            <input type="text" id="instructor" name="instructor" value="{{ old('instructor') }}" required>
        </div>
        <br>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>
        </div>
        <br>
        <div>
            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <br>
        <div>
            <button type="submit"><i class="fa-solid fa-check"></i> Create Course</button>
            <a href="{{ route('courses.index') }}"><i class="fa-solid fa-arrow-left"></i> Cancel</a>
        </div>
    </form>
@endsection
