<?php

namespace App\Http\Controllers;

use App\Models\Players;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = DB::table('players')->get();
        $data = Players::all();
        // dd($data);
        return view('list', compact('data'));
    }

    public function add() {
        $err = '';
        return view('add', compact('err'));
    }

    public function insert(Request $request) {
        // $data = $request -> name;
        // dd($data);
        $err = '';
        if(empty($request -> name)) {
            $err = $err . 'Vui lòng nhập tên ';
        } 
        if(empty($request -> age)) {
            $err = $err . 'Vui lòng nhập tuổi ';
        }

        if(empty($request -> country)) {
            $err = $err . 'Vui lòng nhập quốc tịch ';
        }

        if(empty($request -> position)) {
            $err = $err . 'Vui lòng nhập vị trí ';
        }

        if(empty($request -> salary)) {
            $err = $err . 'Vui lòng nhập lương ';
        }

        if(empty($err)) {
            // dd('insert');
            // DB::table('players') -> insert(
            //     ['name' => $request -> name,
            //     'age' => $request -> age,
            //     'country' => $request -> country,
            //     'position' => $request -> position,
            //     'salary' => $request -> salary]
            // );
            $newPlayer = new Players();
            $newPlayer -> name = $request -> name;
            $newPlayer -> age = $request -> age;
            $newPlayer -> country = $request -> country;
            $newPlayer -> position = $request -> position;
            $newPlayer -> salary = $request -> salary;
            $newPlayer -> save();

            return redirect('/player/list');
        } else {
            // dd('no insert');
            return view('add', compact('err'));
        }
    }

    public function edit($id) {
        // $id = request() -> id;
        // dd($id);

        // $player = DB::table('players') -> where ('id', $id) -> get();
        $player = Players::where('id', $id)->get();
        // dd($player);
        
        return view('edit', compact('player'));
    }

    public function update(Request $request, $id) {
        // DB::table('players') -> where('id', $id) -> update(
        //     ['name' => $request -> name,
        //     'age' => $request -> age,
        //     'country' => $request -> country,
        //     'position' => $request -> position,
        //     'salary' => $request -> salary]
        // );

        Players::where('id', $id) -> update(
            ['name' => $request -> name,
            'age' => $request -> age,
            'country' => $request -> country,
            'position' => $request -> position,
            'salary' => $request -> salary]
        );
        return redirect('/player/list');
    }

    public function delete($id) {
        // DB::table('players') -> where('id', $id) -> delete();
        Players::where('id', $id) -> delete();

        return redirect('/player/list');
    }
}
