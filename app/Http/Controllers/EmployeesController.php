<?php

namespace App\Http\Controllers;

use App\User;
use App\Role;
use App\WorkWeek;
use Illuminate\Http\Request;

/**
 * QuantumEMS - Employees Management Controller
 */
class EmployeesController extends Controller
{
    public function index()
    {
        $employees = User::with(['profile', 'roles'])->paginate(15);
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $roles = Role::all();
        $workWeeks = WorkWeek::all();
        return view('admin.employees.create', compact('roles', 'workWeeks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required',
        ]);

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $user->roles()->attach($data['role_id']);
        return redirect()->route('admin.employees.index');
    }
}
