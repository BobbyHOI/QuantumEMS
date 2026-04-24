@extends('layouts.admin')

@section('title')
Request Leave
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

<div class="col-xl-10">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-8">
                    <h3 class="mb-0">Leave Application</h3>
                </div>
            </div>
        </div>
        <div class=" card-body">
            <form id="leave-request" action="{{ route('admin.leave.store', ['user' => Auth::user() -> id ]) }}" enctype="multipart/form-data" method="POST">
                @csrf

                <h6 class="heading-small text-muted mb-4">Details</h6>
                <div class="pl-lg-4">

                    <div class="row input-daterange datepicker align-items-center">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-control-label" for="start_date">Start Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                    </div>
                                    <input type="text" id="start_date" name="start_date" class="form-control datepicker @error('start_date') is-invalid @enderror" placeholder="Start Date" value="{{ old('start_date') ?? '' }}">

                                    @error('start_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-control-label" for="end_date">End Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="ni ni-calendar-grid-58"></i></span>
                                    </div>
                                    <input type="text" id="end_date" name="end_date" class="form-control datepicker @error('end_date') is-invalid @enderror" placeholder="End Date" value="{{ old('end_date') ?? '' }}">

                                    @error('end_date')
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
                            <label class="form-control-label" for="leave_type_id">Leave Type</label>
                            <select class="form-control" id="leave_type_id" name='leave_type_id' data-toggle="select" data-placeholder="Leave Types">
                                @foreach ($leave_types as $leave_type)
                                <option value="{{ $leave_type->id }}">
                                    {{ $leave_type->name }}
                                </option>
                                @endforeach
                                <option disabled>Buttons</option>
                            </select>
                        </div>

                        <form>
                            <select class="form-control" data-toggle="select" title="Simple select" data-live-search="true" data-live-search-placeholder="Search ...">
                                <option>Alerts</option>
                                <option>Badges</option>
                                <option>Buttons</option>
                                <option>Cards</option>
                                <option>Forms</option>
                                <option>Modals</option>
                            </select>
                        </form>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-control-label" for="description">Description</label>
                            <textarea rows="4" type="description" id="description" name="description" class="form-control @error('description') is-invalid @enderror" placeholder="Description" value="{{ old('description') ?? '' }}"></textarea>

                            @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn-icon btn-primary" type="submit">
                        <span class="btn-inner--icon"><i class="ni ni-bag-17"></i></span>
                        <span class="btn-inner--text">Request</span>
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>
@endsection