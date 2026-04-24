<?php

namespace App\Http\Controllers;

use App\Leave;
use App\LeaveType;
use Illuminate\Http\Request;

/**
 * QuantumEMS - Leave Management Controller
 */
class LeavesController extends Controller
{
    public function index()
    {
        $leaves = Leave::with(['user', 'leaveType'])->paginate(15);
        return view('admin.leaves.index', compact('leaves'));
    }

    public function updateStatus(Request $request, Leave $leave)
    {
        $leave->update(['status' => $request->status]);
        return back()->with('success', 'Leave status updated.');
    }
}
