@extends('layouts.admin')

@section('title')
Create Work Week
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

@if (session('status'))
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <span class="alert-icon"><i class="ni ni-like-2"></i></span>
    <span class="alert-text"><strong>Warning!</strong>{{ session('status') }}</span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="col-xl-10">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-8">
                    <h3 class="mb-0">Working Week </h3>
                </div>
                <div class="col-4 text-right">
                    <!--  <a href="#" class="btn btn-warning" id="save-workweek" onclick="event.preventDefault();
                                                     document.getElementById('work-week').submit()" ;>
                        Save</a> -->
                    <input type="button" class="btn btn-warning" value="Save" id="save-workweek" />
                </div>
            </div>
        </div>
        <div class=" card-body">
            <form id="work-week" action="{{ route('admin.work-week.store')}}" enctype="multipart/form-data" method="POST">
                @csrf

                <h6 class="heading-small text-muted ">Details</h6>
                <div class="pl-lg">

                    <div class="row align-items-center">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-control-label" for="name">Work Week Name</label>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Schedule Name" value="{{ old('name') ?? '' }}">

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="heading-small text-muted ">Details</h6>

                <!-- Light table -->
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Day</th>
                                <th scope="col">Working Day</th>
                                <th scope="col">Start Time</th>
                                <th scope="col">End Time</th>
                            </tr>
                        </thead>

                        @foreach ($days as $day)

                        <tbody class="list">
                            <tr id={{$day}}>
                                <td> <label for="day">{{ucfirst($day)}}</label>
                                    <input type="hidden" id="day" name="{{$day}}_working_day[day]" value="{{$day}}">
                                </td>
                                <td>
                                    <div class="custom-control custom-checkbox ">
                                        <input type="hidden" name="{{$day}}_working_day[work_day]" value="0">
                                        <input type="checkbox" class="custom-control-input" id="working-day-checkbox-{{$day}}" name="{{$day}}_working_day[work_day]" data-name="{{$day}}" value="1" {{old($day.'_working_day.work_day') ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="working-day-checkbox-{{$day}}"></label>
                                    </div>
                                </td>
                                <td>
                                    <div class="workday-start" data-name="{{$day}}" style="position: relative">
                                        <input type="text" class="timepicker form-control form-control-sm @error($day.'_working_day.start_time') is-invalid @enderror" name="{{$day}}_working_day[start_time]" value="{{ old($day.'_working_day.start_time') ?? '' }}">
                                        @error($day.'_working_day.start_time')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </td>
                                <td>
                                    <div class="workday-end" data-name="{{$day}}" style="position: relative">
                                        <input type="text" class="timepicker form-control form-control-sm @error($day.'_working_day.end_time') is-invalid @enderror" name="{{$day}}_working_day[end_time]" value="{{ old($day.'_working_day.end_time') ?? '' }}">
                                        @error($day.'_working_day.end_time')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                        @endforeach
                    </table>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    $('.timepicker').datetimepicker({

        format: 'HH:mm',
        icons: {
            time: "fa fa-clock",
            date: "fa fa-calendar-day",
            up: "fa fa-chevron-up",
            down: "fa fa-chevron-down",
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-screenshot',
            clear: 'fa fa-trash',
            close: 'fa fa-remove'
        }

    });
</script>
@endsection