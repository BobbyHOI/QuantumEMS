@extends('layouts.admin')

@section('title')
Leave details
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
                            <li class="breadcrumb-item"><a href="#">Details</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tables</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="/leave-types/create" class="btn btn-lg btn-neutral"> Add New</a>
                    <a href="#" class="btn btn-sm btn-neutral">Filters</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('content')


@if (session('status'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <span class="alert-icon"><i class="ni ni-like-2"></i></span>
    <span class="alert-text"><strong>Success!</strong>{{ session('status') }}!</span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="col-8">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-8">
                    <h3 class="mb-0">Details</h3>
                </div>
            </div>
        </div>
        <div class=" card-body">

            <ul class="list-group list-group-flush list my--4">

                <li class="list-group-item px-0 py-2">

                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Employee</h5>
                        </div>
                        <div class="col">
                            <h5 class="mb-0">{{$leave->user->first_name}} {{$leave->user->last_name}}</h5>
                        </div>
                    </div>

                </li>

                <li class="list-group-item px-0 py-2">

                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Leave Period</h5>
                        </div>
                        <div class="col">
                            <h5 class="mb-0">{{$leave->start_date}} {{$leave->user->end_date}}</h5>
                        </div>
                    </div>

                </li>

                <li class="list-group-item px-0 py-2">

                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Days Requested</h5>
                        </div>
                        <div class="col">
                            <h5 class="mb-0">{{$leave->name}}</h5>
                        </div>
                    </div>

                </li>

                <li class="list-group-item px-0 py-2">

                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Leave Type</h5>
                        </div>
                        <div class="col">
                            <h5 class="mb-0">{{$leave->leaveType->name}}</h5>
                        </div>
                    </div>

                </li>

                <li class="list-group-item px-0 py-2">

                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">Status</h5>
                        </div>
                        <div class="col">
                            <h5 class="mb-0">{{$leave->status}}</h5>
                        </div>
                    </div>

                </li>

            </ul>
        </div>
    </div>
</div>



<!-- Dark table -->
<div class="row">
    <div class="col-8">
        <div class="card bg-default shadow">
            <div class="card-header bg-transparent border-0">
                <h3 class="text-white mb-0">History</h3>
            </div>
            <div class="table-responsive">
                <table class="table align-items-center table-dark table-flush">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="sort" data-sort="name">Action</th>
                            <th scope="col" class="sort" data-sort="description">Date</th>
                            <th scope="col" class="sort" data-sort="status">Person</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody class="list">




                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection