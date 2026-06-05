<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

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

    <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="course_code">Course Code:</label>
            <input type="text" id="course_code" name="course_code" value="{{ $course->course_code }}" required>
        </div>
            <br>

        <div>
            <label for="course_title">Course Title:</label>
            <input type="text" id="course_title" name="course_title" value="{{ $course->course_title }}" required>
        </div>
        <br>
        <div>
            <label for="instructor">Instructor:</label>
            <input type="text" id="instructor" name="instructor" value="{{ $course->instructor }}" required>
        </div>
        <br>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description" required>{{ $course->description }}</textarea>
        </div>
        
        <div>
            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/*">
            @if ($course->image)
                <p>Current Image: <img src="{{ asset('images/' . $course->image) }}" width="50" height="50"></p>
            @endif
        </div>

        <div>
            <button type="submit">Update Course</button>
            <a href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
</body>
</html>
