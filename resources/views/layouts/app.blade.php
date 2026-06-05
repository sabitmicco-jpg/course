<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Course')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('courses.index') }}"><i class="fa-solid fa-book"></i> Courses</a> |
            <a href="{{ route('courses.create') }}"><i class="fa-solid fa-plus"></i> Add Course</a>
        </nav>
    </header>

    <main>
        @if (session('success'))
            <div role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
    @yield('scripts')
</body>
</html>
