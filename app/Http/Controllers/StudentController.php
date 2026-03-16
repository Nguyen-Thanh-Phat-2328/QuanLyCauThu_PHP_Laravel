<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('students')->get();
        return view('student.index', compact('data'));
    }

    public function add()
    {
        return view('student.add');
    }

    public function insert(Request $request) {
        $name = $request -> name;
        $gender = $request -> gender == 1 ? 'Nam' : 'Nữ';
        $class = $request -> class;
        $age = $request -> age;
        DB::table('students') -> insert(
            ['name' => $name, 'age' => $age, 'gender' => $gender, 'class' => $class]
        );
        return redirect('/student/list');
    }

    public function edit($id) {
        $student = DB::table('students') -> where('id', $id) -> get();
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, $id) {
        $name = $request -> name;
        $gender = $request -> gender == 1 ? 'Nam' : 'Nữ';
        $class = $request -> class;
        $age = $request -> age;
        DB::table('students') -> where ('id', $id) -> update([
            'name' => $name,
            'gender' => $gender,
            'class' => $class,
            'age' => $age
        ]);
        return redirect('/student/list');
    }

    public function delete($id) {
        DB::table('students') -> where('id', $id) -> delete();
        return redirect('/student/list');
    }
}
