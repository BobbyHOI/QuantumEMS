@extends('layouts.admin')

@section('title')
New Employee
@endsection

@section('header')
<!-- Header -->
<!-- Header -->
<div class="header pb-6 d-flex align-items-center" style="min-height: 100px;  background-size: cover; background-position: center top;">
    <!-- Mask -->
    <!-- Header container -->

</div>
@endsection

@section('content')

<div class="col-xl-10 order-xl-1">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-8">
                    <h3 class="mb-0">Add Employee</h3>
                </div>
                <div class="col-4 text-right">
                    <a href="/employees" class="btn btn-warning" onclick="event.preventDefault();
                                                     document.getElementById('add-employee').submit()" ;>
                        Add</a>
                </div>
            </div>
        </div>
        <div class=" card-body">
            <form id="add-employee" action="/employees" enctype="multipart/form-data" method="POST">
                @csrf

                <div class="nav-wrapper">
                    <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-icons-text" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0 active" id="tabs-icons-text-1-tab" data-toggle="tab" href="#tabs-icons-text-1" role="tab" aria-controls="tabs-icons-text-1" aria-selected="true"></i>Main</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-2-tab" data-toggle="tab" href="#tabs-icons-text-2" role="tab" aria-controls="tabs-icons-text-2" aria-selected="false">Additional</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-3-tab" data-toggle="tab" href="#tabs-icons-text-3" role="tab" aria-controls="tabs-icons-text-3" aria-selected="false"></i>settings</a>
                        </li>
                    </ul>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="tabs-icons-text-1" role="tabpanel" aria-labelledby="tabs-icons-text-1-tab">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label" for="first_name">First Name</label>
                                            <input type="text" id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') ?? ''}}" autofocus>

                                            @error('first_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label" for="last_name">Last Name</label>
                                            <input type="text" id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') ?? ''}}" autofocus>

                                            @error('last_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label" for="email">Email Address</label>
                                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email Address" value="{{ old('email') ?? '' }}">

                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label" for="hire_date">Hire Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                                </div>
                                                <input type="text" id="hire_date" name="hire_date" class="form-control datepicker @error('hire_date') is-invalid @enderror" placeholder="Select Hire Date" value="{{ old('hire_date') ?? '' }}">

                                                @error('hire_date')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="direct_manager">Direct Manager</label>
                                        <select class="form-control" id="direct_manager" name='direct_manager'>
                                            <option>None</option>
                                            <option>2</option>
                                            <option>3</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="approval_flow">Approval Flow</label>
                                        <select class="form-control" id="approval_flow" name='approval_flow'>
                                            <option>Basic Approval Flow</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="working_week">Working week</label>
                                        <select class="form-control" id="working_week" name='working_week' placeholder="Choose Work Hours">
                                            <option>Full week -- 40h</option>
                                            <option>Half Week -- 20h</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="holiday_calendar">Holidays calendar</label>
                                        <select class="form-control" id="holiday_calendar" name='holiday_calendar'>
                                            <option>None</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="contract_type">Contract Type</label>
                                        <select class="form-control" id="contract_type" name='contract_type'>
                                            <option>Default</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="teams">Teams</label>
                                        <input type="teams" id="teams" name="teams" class="form-control @error('teams') is-invalid @enderror" placeholder="Choose Team" value="{{ old('teams') ?? '' }}">

                                        @error('teams')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <!--Tab 2  ACCURAL -- Hidden if subtype -->
                            <div class="tab-pane fade" id="tabs-icons-text-2" role="tabpanel" aria-labelledby="tabs-icons-text-2-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="sex">Gendar</label>
                                        <select class="form-control" id="sex" name='sex'>
                                            <option>-</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="position">Position</label>
                                        <select class="form-control" id="position" name='position' placeholder="Choose Work Hours">
                                            <option>xx</option>
                                            <option>x</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="birth_date">Birth Date</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                            </div>
                                            <input type="text" id="birth_date" name="birth_date" class="form-control datepicker @error('birth_date') is-invalid @enderror" placeholder="Select Hire Date" value="{{ old('birth_date') ?? '' }}">

                                            @error('birth_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <h6 class="heading-small text-muted mb-4">Experience</h6>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="experience_hire_date">Hire Date</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                            </div>
                                            <input type="text" id="experience_hire_date" name="experience_hire_date" class="form-control datepicker @error('experience_hire_date') is-invalid @enderror" placeholder="Select Hire Date" value="{{ old('experience_hire_date') ?? '' }}">

                                            @error('experience_hire_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="experience_probation_end_date">Probation End Date</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                            </div>
                                            <input type="text" id="experience_probation_end_date" name="experience_probation_end_date" class="form-control datepicker @error('experience_probation_end_date') is-invalid @enderror" placeholder="Select Probation End Date" value="{{ old('experience_probation_end_date') ?? '' }}">

                                            @error('experience_probation_end_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="experience_termination_date">Termination Date</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                            </div>
                                            <input type="text" id="experience_termination_date" name="experience_termination_date" class="form-control datepicker @error('experience_termination_date') is-invalid @enderror" placeholder="Select Termination Date" value="{{ old('experience_termination_date') ?? '' }}">

                                            @error('experience_termination_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                <label class="form-control-label">Seniority Before Hire</label>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">

                                            <input type="text" id="seniority_years" name="seniority_years" class="form-control @error('seniority_years') is-invalid @enderror" placeholder="" value="{{ old('seniority_years') ?? ''}}" autofocus>
                                            <label class="form-control-label" for="seniority_years">Years</label>
                                            @error('seniority_years')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <input type="text" id="seniority_months" name="seniority_months" class="form-control @error('seniority_months') is-invalid @enderror" placeholder="" value="{{ old('seniority_months') ?? ''}}" autofocus>
                                            <label class="form-control-label" for="seniority_months">Months</label>

                                            @error('seniority_months')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- TAB # REQUESTING -->

                            <div class="tab-pane fade" id="tabs-icons-text-3" role="tabpanel" aria-labelledby="tabs-icons-text-3-tab">

                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>
</div>
@endsection