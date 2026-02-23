<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    public static function getFeaturedCourses($limit = 6)
    {
        return self::select('courses.*', 'categories.name as category_name', 'users.name as instructor_name')
            ->selectRaw('ROUND(AVG(reviews.rating), 1) as rating, COUNT(DISTINCT enrollments.user_id) as students_count')
            ->leftJoin('categories', 'courses.category_id', '=', 'categories.id')
            ->leftJoin('users', 'courses.instructor_id', '=', 'users.id')
            ->leftJoin('reviews', 'courses.id', '=', 'reviews.course_id')
            ->leftJoin('enrollments', 'courses.id', '=', 'enrollments.course_id')
            ->where('courses.is_featured', 1)
            ->where('courses.is_published', 1)
            ->groupBy('courses.id')
            ->orderBy('courses.created_at', 'DESC')
            ->limit($limit)
            ->get();
    }
}
