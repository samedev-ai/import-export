<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(2);
        return view('users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $userData = $request->validated();
        User::create([
            'name' => $userData['name'],
            'password' => Hash::make('password123'),
            'email' => $userData['email'],
            'remember_token' => $userData['address']
        ]);
        return redirect()->route('users.index')->with('success','post created succesfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function import(Request $request){
        $request->validate([
            'file' => 'required|file|mimes:csv,xls,xlsx,txt|max:2048'
        ]);

        Excel::queueImport(new UsersImport,$request->file('file'));

        return back()->with('success','users imported successfully');
    }

    public function export(){
        return Excel::download(new UsersExport,'users.xlsx');

        // Excel::queue(new UsersExport, 'users.xlsx', 'exports')->then(function () {
        //     // Send email notification with download link
        // });
    }

    public function test(){
        $users = User::get();
  
        return view('users.test', compact('users'));
    }
}
