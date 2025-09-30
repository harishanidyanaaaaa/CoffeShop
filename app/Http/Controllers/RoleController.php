<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $role = Role::all();
        return view('Role.index', compact('role'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
            $request->validate([
                'name' => 'required|string',
            ]);

            try {
                $role = new Role();
                $role->name = $request->name;
                $role->guard_name = 'web';
                $role->save();
                return redirect()->route('Role-Index')->with('success', 'Role berhasil ditambahkan');
            } catch (\Exception $e) {
                return redirect()->route('Role-Index')->with('error', 'Role gagal ditambahkan');
            }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        $request->validate([
            'name' => 'required|string',
        ]);

        try {
            $role = Role::find($id);
            $role->name = $request->name;
            $role->guard_name = 'web';
            $role->save();
            return redirect()->route('Role-Index')->with('success', 'Role berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('Role-Index')->with('error', 'Role gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            Role::destroy($id);
            return redirect()->route('Role-Index')->with('success', 'Role berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('Role-Index')->with('error', 'Role gagal dihapus');
        }
    }
}
