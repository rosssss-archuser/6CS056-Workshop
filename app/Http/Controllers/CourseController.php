<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $courses = $user->isAdmin()
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();
        $user = $request->user();

        $query = $user->isAdmin()
            ? Course::query()
            : $user->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return response()->json(
            $query->latest()->get([
                'id',
                'name',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ])
        );
    }

    public function create()
    {
        return view('course.create', ['course' => new Course]);
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        abort_unless($this->canAccess($course), 404);
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        abort_unless($this->canAccess($course), 404);
        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        abort_unless($this->canAccess($course), 404);
        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        abort_unless($this->canAccess($course), 404);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function canAccess(Course $course): bool
    {
        $user = Auth::user();

        return $user->isAdmin() || $course->user_id === $user->id;
    }
}
