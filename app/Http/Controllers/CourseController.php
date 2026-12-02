<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Field;
use App\Models\Grade;
use DB;
use Illuminate\Http\Request;
use Validator;

class CourseController extends Controller
{
    public function coursesOfClassroom($id)
    {
        $data = Classroom::where('id', $id)->get(['title', 'field_id', 'level'])[0];
        $courses = Course::where("field_id", $data['field_id'])
            ->where("level", $data['level'])
            ->get(['id', 'title']);
        return $courses;
    }

    public function getAvergaeOfCourses()
    {
        $data =[
            'titles' => [],
            'values' => []
        ];
        $lastYear = optional(Grade::orderBy('year', 'desc')->first())->year;
        $lastSemester = optional(Grade::orderBy('semester', 'desc')->first())->semester;
        $averageGrade = DB::table('grades as g')
            ->select(DB::raw('avg(amount) as avg'), 'c.title')
            ->join('courses as c', 'g.course_id', '=', 'c.id')
            ->where('amount', '<>', 0)
            ->where('year', $lastYear)
            ->where('semester', $lastSemester)
            ->groupBy('course_id')
            ->get();
        foreach($averageGrade as $item){
            array_push($data['titles'], $item->title);
            array_push($data['values'], floatval($item->avg));
        }
        return $data;
        
    }
    public function showCourseManager()
    {
        $courses = Course::with('field')->orderBy('level')->orderBy('title')->get();
        $fields = Field::all();
        return view('admin.courseManager.list', ['courses' => $courses, 'fields' => $fields]);
    }
    public function showCourseCreate()
    {
        $fields = Field::all();
        return view('admin.courseManager.create', ['fields' => $fields]);
    }
    public function storeCourse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'numeric', 'between:1,10'],
            'level' => ['required', 'numeric', 'between:1,12'],
            'field_id' => ['required', 'exists:fields,id'],
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }
        $course = Course::create([
            'title' => $request->get('title'),
            'unit' => $request->get('unit'),
            'level' => $request->get('level'),
            'field_id' => $request->get('field_id'),
        ]);
        if ($course) {
            return redirect(route('show_course_manager'))->with('status', __('درس با موفقیت اضافه شد'));
        }
        return redirect()->back()->with('error', 'خطا در هنگام افزودن درس');
    }
    public function showCourseEdit($id)
    {
        $course = Course::findOrFail($id);
        $fields = Field::all();
        return view('admin.courseManager.edit', ['course' => $course, 'fields' => $fields]);
    }
    public function updateCourse($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'numeric', 'between:1,10'],
            'level' => ['required', 'numeric', 'between:1,12'],
            'field_id' => ['required', 'exists:fields,id'],
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }
        $course = Course::findOrFail($id);
        $course->title = $request->get('title');
        $course->unit = $request->get('unit');
        $course->level = $request->get('level');
        $course->field_id = $request->get('field_id');
        if ($course->save()) {
            return redirect(route('show_course_manager'))->with('status', __('درس با موفقیت بروزرسانی شد'));
        }
        return redirect()->back()->with('error', 'خطا در هنگام بروزرسانی درس');
    }
    public function destroyCourse($id)
    {
        $course = Course::findOrFail($id);
        if ($course->delete()) {
            return redirect(route('show_course_manager'))->with('status', __('درس با موفقیت حذف شد'));
        }
        return redirect()->back()->with('error', 'خطا در هنگام حذف درس');
    }
}
