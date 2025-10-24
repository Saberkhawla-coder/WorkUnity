<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
class employesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = Employees::all();
        return view('CRUD.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        //
        return view('CRUD.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Employees::create([
            'nom'=>$request->input('nom'),
            'prenom'=>$request->input('prenom'),
            'post'=>$request->input('post'),
            'email'=>$request->input('email'),
        ]);
        return redirect()->route('employee.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employees $employee)
    {
        //
        return view('CRUD.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employees $employee)
    {
        //
        return view('CRUD.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employees $employee)
    {

        //
        $employee->update([
            'nom'=>$request->nom,
            'prenom'=>$request->prenom,
            'email'=>$request->email,
            'post'=>$request->post,
        ]);
        return redirect()->route('employee.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employees $employee)
    {
        //
        $employee->delete();
        return redirect()->route('employee.index');
    }
}
