<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $auth = auth()->user(); // Mendapatkan pengguna yang sedang login

        // Jika pengguna memiliki role_id 1, ambil semua pengguna
        if ($auth->role_id == 1) {
            $user = User::all();
        } else {
            // Jika pengguna memiliki role_id 2, ambil hanya data dirinya
            $user = User::where('id', $auth->id)->get();
        }

        $role = Role::all(); // Ambil semua role

        return view('User.index')->with('user', $user)->with('role', $role);
    }
    public function store(Request $request)
    {
        $input = $request->all();
        User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'role_id' => $input['role_id'],
            'password' => Hash::make($request['password']),



        ]);

        return redirect('/User');
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role_id = $request->role_id;

        $user->save();
        return redirect('/User');
    }

    public function destroy($id)
    {

        $u = User::findOrFail($id);
        $u->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
