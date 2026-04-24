<?php

namespace App\Http\Controllers;

use App\Profile;
use App\User;
use Illuminate\Http\Request;

class ProfilesController extends Controller
{
    public function show(Request $request, User $user)
    {
        return view('admin.profile.show', compact('user'));
    }

    public function edit(Request $request, User $user)
    {
        return view('admin.profile.edit', compact('user'));
    }

    public function update(User $user)
    {
        $data = request()->validate([
            'first_name' => '',
            'last_name' => '',
            'employee_id' => '',
            'address' => '',
            'sex' => '',
            'dob' => '',
            'image' => '',
        ]);

        // $user = new User([
        //     'first_name' => $data['first_name'],
        //     'last_name' => $data['last_name'],
        // ]);

        $profile = $user->profile([
            'employee_id' => $data['employee_id'],
            'address' => $data['address'],
        ]);

        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];
        $user->profile->employee_id = $data['employee_id'];
        $user->profile->address = $data['address'];
        $user->push();

        return redirect("/profile/$user->id");
    }
}
