## Course Management System - Setup Instructions

### What Has Been Created

1. **Model** - `app/Models/Course.php`
   - Eloquent model with fillable fields: course_code, course_title, instructor, description, image

2. **Controller** - `app/Http/Controllers/CourseController.php`
   - Full CRUD operations (Create, Read, Update, Delete)
   - File upload handling for course images
   - Validation for all inputs

3. **Views** (No CSS styling as requested)
   - `resources/views/courses/index.blade.php` - List all courses with table format
   - `resources/views/courses/create.blade.php` - Form to add new course
   - `resources/views/courses/edit.blade.php` - Form to edit existing course
   - `resources/views/courses/show.blade.php` - Display single course details

4. **Routes** - Updated `routes/web.php`
   - Resourceful routes automatically created via `Route::resource('courses', CourseController::class)`
   - URLs available:
     - GET `/courses` - View all courses
     - GET `/courses/create` - Create form
     - POST `/courses` - Store new course
     - GET `/courses/{id}` - View course details
     - GET `/courses/{id}/edit` - Edit form
     - PUT `/courses/{id}` - Update course
     - DELETE `/courses/{id}` - Delete course

5. **Database**
   - Migration file: `database/migrations/2024_01_01_000000_create_courses_table.php`
   - SQL file: `database/migrations/courses.sql`

### Database Configuration
- **Connection**: MySQL (already configured in .env)
- **Host**: 127.0.0.1
- **Port**: 3306
- **Database**: course
- **User**: root
- **Password**: (empty)

### Setup Steps

#### Step 1: Start XAMPP Services
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

#### Step 2: Create Database Table

**Option A: Using phpMyAdmin (Recommended)**
1. Go to http://localhost/phpmyadmin
2. Select database "course"
3. Click "SQL" tab
4. Copy and paste contents of `database/migrations/courses.sql`
5. Click "Go"

**Option B: Using Terminal/Command Line**
1. Open Command Prompt/PowerShell
2. Navigate to project: `cd c:\xampp\htdocs\Course`
3. Run: `php migrate-courses.php`

**Option C: Using Laravel Artisan**
1. Open Command Prompt/PowerShell
2. Navigate to project: `cd c:\xampp\htdocs\Course`
3. Run: `php artisan migrate`

#### Step 3: Create Images Directory
Create folder: `public/images` (if it doesn't exist)

#### Step 4: Access the Application
1. Start Apache in XAMPP
2. Visit: http://localhost/Course/public/courses
3. Or: http://localhost/Course/public (then add /courses to URL)

### Features

✓ Create new courses with details (code, title, instructor, description)
✓ Upload course images
✓ View all courses in table format
✓ View individual course details
✓ Edit existing courses
✓ Delete courses
✓ Form validation
✓ Error handling
✓ Success messages
✓ Simple, clean UI (no CSS framework as requested)

### File Uploads
- Images are stored in: `public/images/`
- Supported formats: jpeg, png, jpg, gif
- Max file size: 2MB

### Validation Rules
- Course Code: Required, Unique
- Course Title: Required
- Instructor: Required
- Description: Required
- Image: Optional, image file, max 2MB

### Notes
- Database connection uses root user with no password
- Modify `.env` if your database credentials are different
- Ensure XAMPP MySQL service is running before using the application
