<?php

namespace App\Http\Controllers;

use App\LeaveType;
use App\User;
use Illuminate\Http\Request;

class LeaveTypesController extends Controller
{
    public function index(Request $request)
    {

        $leave_types = LeaveType::all();

        return view('admin.leave-types.index', compact('leave_types'));
    }

    public function create(Request $request)
    {

        return view('admin.leave-types.create');
    }

    public function store(Request $request)
    {
        $data = request()->validate([
            'name' => 'required',
            'description' => 'required',
            'status' => '',

        ]);

        //$data = ['name' => 'second ', 'description' => 'second slug', 'status' => '1',];
        //$data = ['name' => 'slug', 'description' => 'slug', 'status' => '1',];

        //auth()->user()->leaveType->create($data);
        LeaveType::create($data);
        return redirect()->route('admin.leave-types.index');
    }
}
