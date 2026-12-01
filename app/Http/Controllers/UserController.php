<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3|max:50',
            'full_name' => 'required|min:2|max:100',
            'password' => 'required|min:8|max:255',
        ]);

        $avatarName = null;

        if ($request->hasFile('avatar')) {

            $avatar = $request->file('avatar');

            $avatarName = time() . '_' .
                $avatar->getClientOriginalName();

            $avatar->move(
                public_path('uploads/avatars'),
                $avatarName
            );
        }

        User::create([
            'username' => $request->username,
            'full_name' => $request->full_name,
            'password' => bcrypt($request->password),
            'avatar' => $avatarName,
            'created_at' => now()
        ]);

        return redirect('/users');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|min:3|max:50',
            'full_name' => 'required|min:2|max:100',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'username' => $request->username,
            'full_name' => $request->full_name,
        ];

        if ($request->hasFile('avatar')) {

            $avatar = $request->file('avatar');

            $avatarName = time() . '_' .
                $avatar->getClientOriginalName();

            $avatar->move(
                public_path('uploads/avatars'),
                $avatarName
            );

            $data['avatar'] = $avatarName;
        }

        $user->update($data);

        return redirect('/users');
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect('/users');
    }
}