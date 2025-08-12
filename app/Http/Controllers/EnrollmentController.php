<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class EnrollmentController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    // Student: enroll to a course
    public function store(Request $request, $courseId)
    {
        $user = Auth::user();

        // Only students should enroll (optional)
        if($user->role !== 'student'){
            return back()->with('error','Only students can enroll in courses.');
        }

        $course = Course::findOrFail($courseId);

        // If course is paid, handle payment flow first (simple check)
        if($course->price > 0){
            return back()->with('error','This is a paid course. Payment integration required before enrolling.');
        }

        // Prevent duplicate
        $exists = Enrollment::where('user_id',$user->id)->where('course_id',$course->id)->exists();
        if($exists){
            return back()->with('success','You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        return redirect()->route('enrollments.my')->with('success','Enrolled successfully.');
    }

    // Student: view own enrollments
    public function myEnrollments()
    {
        $user = Auth::user();
        $enrollments = $user->enrollments()->with('course')->get();
        return view('enrollments.my', compact('enrollments'));
    }

    // Student: unenroll / cancel
    public function destroy($courseId)
    {
        $user = Auth::user();
        $enrollment = Enrollment::where('user_id',$user->id)->where('course_id',$courseId)->first();
        if(!$enrollment) return back()->with('error','Not enrolled.');

        $enrollment->update(['status'=>'cancelled']);
        // or $enrollment->delete();

        return back()->with('success','Enrollment cancelled.');
    }

    // Instructor: view students for a course
    public function students($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        if($course->created_by != $user->id && $user->role !== 'admin'){
            abort(403);
        }

        $students = $course->students()->get(); // returns users
        return view('enrollments.students', compact('course','students'));
    }
}
