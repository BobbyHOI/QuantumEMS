<?php

namespace App\Http\Controllers;

use App\LeaveType;
use App\Leave;
use App\User;
use App\WorkWeek;
use Illuminate\Http\Request;

class WorkWeekController extends Controller
{

    public function create(Request $request)
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday',];

        return view('admin.work-week.create', compact('days'));
    }

    public function index(Request $request)
    {
        $dates = 'xx';

        $data['start_date' . $dates] = '2020-07-22 22:17:26';

        dd($data['start_datexx']);

        $user = auth()->user();
        $leaves = Leave::all();

        return view('admin.leaves.index', compact('leaves', 'user'));
    }

    public function store(Request $request)
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday',];
        $validate_array = ['name' => 'required'];
        for ($x = 0; $x <= 6; $x++) {
            $validate_array[$days[$x] . '_working_day.start_time'] = 'required_if:' . $days[$x] . '_working_day.work_day,1';
            $validate_array[$days[$x] . '_working_day.end_time'] = 'bail|exclude_if:' . $days[$x] . '_working_day.work_day,0|after:' . $days[$x] . '_working_day.start_time';
        }
        $customMessages = [];
        for ($x = 0; $x <= 6; $x++) {
            $customMessages[$days[$x] . '_working_day.start_time.required_if'] = 'Required with ' . $days[$x] . ' selected';
            $customMessages[$days[$x] . '_working_day.end_time.required_if'] = 'Required with ' . $days[$x] . ' selected';
            $customMessages[$days[$x] . '_working_day.end_time.after'] = 'Time must be after ' . $days[$x] . ' start time';
        }
        $data = $this->validate($request, $validate_array, $customMessages);

        $workdays_data = $request->except(['name', '_token']);
        //dd($workdays_data);
        $workweek_name = $data['name'];
        // $workweek = new WorkWeek([
        //     'name' => $workweek_name,
        // ]);
        $workweek_data = [
            'name' => $workweek_name
        ];

        $workweek = WorkWeek::create($workweek_data);
        WorkWeek::find($workweek->id)->workdays()->insert($workdays_data);
        //$workweek->workdays()->create($workdays_data);
        //dd($workweek);
        //$workweek->save();
        //$workweek->create();
        //$workweek->workdays()->create($workdays_data);

        // $data = $request->except(['name', '_token']);
        //dd($data);

        //dd($request->all());
        // dd($request->input('monday_working_day'), $request->input('tuesday_working_day'));
        //dd($data['start_datexx']);

        // WorkWeek::create($data);
        // $WorkWeeks = WorkWeek::all();
        // dd(WorkWeek::all());


        //$leave = auth()->user()->leaves()->create($data);

        // $dates = 'xx';

        // $data['start_date' . $dates] = '2020-07-22 22:17:26';
        //$data['end_date'] = '2020-07-25 22:17:26';

        // $data = [
        //     ['day'=>'monday', 'work_day'=> 4096, 'start_time'=>'Coder 1','end_time'=>'Coder 1'],
        //     ['user_id'=>'Coder 2', 'subject_id'=> 2048],
        // ]

        return redirect()->route('admin.leave.details', [$leave])->with('status', 'Leave Request Was Succesfull');
    }

    public function show(Request $request, User $user)
    {
        $leaves = $user->leaves;

        return view('admin.leaves.show', compact('leaves', 'user'));
    }

    public function details(Request $request, Leave $leave)
    {
        return view('admin.leaves.details', compact('leave'));
    }

    public function edit(Request $request, User $user)
    {
        $user = User::find(2);
        // dd($user->hasRole('web-developer'));
        // will return true
        // dd($user->givePermissionsTo('view-users'));
        dd($user->can('view-users'));
        // will return false
        return view('admin.leaves.edit', compact('user'));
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

        return redirect("/leaves/$user->id");
    }
}
