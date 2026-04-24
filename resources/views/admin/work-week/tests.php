@extends('layouts.admin')

@section('title')
Leave Requests
@endsection

@section('header')

<!-- Header -->
<!-- Header -->
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Leave</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">Tables</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Requests</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="/leave-types/create" class="btn btn-lg btn-neutral"> My</a>
                    <a href="#" class="btn btn-sm btn-neutral">All</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('content')

<!-- Dark table -->
<div class="row">
    <div class="col">
        <div class="card bg-default shadow">
            <div class="card-header bg-transparent border-0">
                <h3 class="text-white mb-0">Dark table</h3>
            </div>
            <div class="table-responsive">
                <table class="table align-items-center table-dark table-flush table-striped table-hover" id="datatable-my-leaves">
                    <thead class="thead-dark">
                        <tr>
                            <th>Leave Type</th>
                            <th>Leave Period</th>
                            <th>Requested</th>
                            <th>Status</th>
                            <th class="no-sort"></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($leaves as $leave)
                        <tr>
                            <td class="name">
                                {{ $leave -> leaveType -> name}}
                            </td>
                            <td class="leave_period">
                                {{ $leave->start_date}} - {{ $leave->end_date}}
                            </td>
                            <td class="days_requested">
                                {{ $leave->id}}
                            </td>

                            @if ($leave -> status == 0)
                            <td>
                                <span class="badge badge-dot mr-4">
                                    <i class="bg-warning"></i>
                                    <span class="status">inactive</span>
                                </span>
                            </td>
                            @elseif ($leave -> status == 1)
                            <td>
                                <span class="badge badge-dot mr-4">
                                    <i class="bg-success"></i>
                                    <span class="status">active</span>
                                </span>
                            </td>
                            @endif

                            <!-- IF ADMIN ADD APPROVE (\/) AND REJECT (X) -->
                            <td>
                                Data
                                <div class="btn-group pull-right">
                                    <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Accept">
                                        <i class="fas fa-user-edit"></i>
                                    </a>

                                    <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Reject">
                                        <i class="fas fa-trash"></i>
                                    </a>

                                    <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Download PDF">
                                        <i class="fas fa-user-edit"></i>
                                    </a>
                                    <!-- CHECK TABLE ACTION DELETE -->
                                    <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Cancel">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>

                            <td class="table-actions">
                                <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Accept">
                                    <i class="fas fa-user-edit"></i>
                                </a>

                                <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Reject">
                                    <i class="fas fa-trash"></i>
                                </a>

                                <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Download PDF">
                                    <i class="fas fa-user-edit"></i>
                                </a>
                                <!-- CHECK TABLE ACTION DELETE -->
                                <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Cancel">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach



                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Dark table -->
<div class="row">
    <div class="col">
        <div class="card bg-default shadow">
            <div class="card-header bg-transparent border-0">
                <h3 class="text-white mb-0">Dark table</h3>
            </div>
            <div class="table-responsive" data-toggle="list" data-list-values='["name", "leave_period", "days_requested", "status"]'>
                <table class="table align-items-center table-dark table-flush table-striped table-hover" id="datatable-basic">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="sort" data-sort="name">Leave Type</th>
                            <th scope="col" class="sort" data-sort="leave_period">Leave Period</th>
                            <th scope="col" class="sort" data-sort="days_requested">Requested</th>
                            <th scope="col" class="sort" data-sort="status">Status</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody class="list">

                        @foreach ($leaves as $leave)
                        <tr>
                            <td class="name">
                                {{ $leave -> leaveType -> name}}
                            </td>
                            <td class="leave_period">
                                {{ $leave->start_date}} - {{ $leave->end_date}}
                            </td>
                            <td class="days_requested">
                                {{ $leave->id}}
                            </td>

                            @if ($leave -> status == 0)
                            <td>
                                <span class="badge badge-dot mr-4">
                                    <i class="bg-warning"></i>
                                    <span class="status">inactive</span>
                                </span>
                            </td>
                            @elseif ($leave -> status == 1)
                            <td>
                                <span class="badge badge-dot mr-4">
                                    <i class="bg-success"></i>
                                    <span class="status">active</span>
                                </span>
                            </td>
                            @endif

                            <!-- IF ADMIN ADD APPROVE (\/) AND REJECT (X) -->

                            <td class="table-actions">
                                <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Accept">
                                    <i class="fas fa-user-edit"></i>
                                </a>

                                <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Reject">
                                    <i class="fas fa-trash"></i>
                                </a>

                                <a href="#!" class="table-action" data-toggle="tooltip" data-original-title="Download PDF">
                                    <i class="fas fa-user-edit"></i>
                                </a>
                                <!-- CHECK TABLE ACTION DELETE -->
                                <a href="#!" class="table-action table-action-delete" data-toggle="tooltip" data-original-title="Cancel">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach



                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection