<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
        public function create()
        {
            return view('students.create');
        }

        public function store(Request $request)
        {
            $validated=$request->validate([
                'student_id'=>'required|string|max:50|unique:students,student_id',
                'name'=>'required|string|max:255',
                'email'=>'required|email|max:255|unique:students,email',
                'phone'=>'nullable|string|max:20',
                'gender'=>'required|in:Male,Female,Other',
                'course'=>'required|string|max:100',
                'address'=>'nullable|string|max:255',
            ]);

            Student::create($validated);

            return redirect()->route('students.create')->with('success','Student added Successfully');
        }

        public function index(Request $request)
        {
            $query = Student::query();

            if($request->filled('search'))
                {
                    $search=$request->search;

                    $query->where(function($q) use($search) {
                        $q->where('student_id', 'like', "%{$search}%")
                            ->orWhere('name','like', "%{$search}%")
                            ->orWhere('email','like',"%{$search}%")
                            ->orWhere('course','like',"%{$search}%");
                    });
                }
            $students = $query->latest()->paginate(5)->withQueryString();

            return view('students.index',compact('students'));
        }

        public function edit($id)
        {
            $students=Student::findOrFail($id);
            return view('students.edit', compact('students'));
        }

        public function update(Request $request, $id)
        {
            $validated=$request->validate([
                'student_id'=> 'required',
                'name'=>'required',
                'email'=>'required|email',
                'phone'=>'required',
                'gender'=>'required',
                'course'=>'required',
                'address'=>'required',
            ]);

            $students=Student::findOrFail($id);

            $students->update($validated);

            return redirect()->route('students.index')->with('success','Student updated successfully');
        }

        public function destroy($id)
        {
            $students=Student::findOrFail($id);
            $students->delete();
            return redirect()->route('students.index')->with('success','Student delete successfully');
        }
}
