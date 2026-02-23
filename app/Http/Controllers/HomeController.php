<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $courses = Courses::getFeaturedCourses();
        $categories = Category::orderBy('name', 'asc')->get();
        $testimonials = Review::getLatestReviews();
        
        return view('home', compact('courses', 'categories', 'testimonials'));
    }
}
