@extends('layouts.admin')

@section('title')
Add Leave Type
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
                    <h3 class="mb-0">Add Leave Type</h3>
                </div>
                <div class="col-4 text-right">
                    <a href="/leave-types" class="btn btn-warning" onclick="event.preventDefault();
                                                     document.getElementById('add-leave-types').submit()" ;>
                        Add</a>
                </div>
            </div>
        </div>
        <div class=" card-body">
            <form id="add-leave-types" action="/leave-types" enctype="multipart/form-data" method="POST">
                @csrf

                <h6 class="heading-small text-muted mb-4">Details</h6>
                <div class="pl-lg-4">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label" for="name">Name</label>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Name" value="{{ old('name') ?? '' }}">

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label" for="description">Description</label>
                                <input type="description" id="description" name="description" class="form-control @error('description') is-invalid @enderror" placeholder="Description" value="{{ old('description') ?? '' }}">

                                @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-wrapper">
                    <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-icons-text" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0 active" id="tabs-icons-text-1-tab" data-toggle="tab" href="#tabs-icons-text-1" role="tab" aria-controls="tabs-icons-text-1" aria-selected="true"></i>General</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-2-tab" data-toggle="tab" href="#tabs-icons-text-2" role="tab" aria-controls="tabs-icons-text-2" aria-selected="false">Accural</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-3-tab" data-toggle="tab" href="#tabs-icons-text-3" role="tab" aria-controls="tabs-icons-text-3" aria-selected="false"></i>Requested</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-4-tab" data-toggle="tab" href="#tabs-icons-text-4" role="tab" aria-controls="tabs-icons-text-4" aria-selected="true"></i>Carry Over</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-5-tab" data-toggle="tab" href="#tabs-icons-text-5" role="tab" aria-controls="tabs-icons-text-5" aria-selected="false">Fields & Visibility</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-6-tab" data-toggle="tab" href="#tabs-icons-text-6" role="tab" aria-controls="tabs-icons-text-6" aria-selected="false"></i>Attachments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-7-tab" data-toggle="tab" href="#tabs-icons-text-7" role="tab" aria-controls="tabs-icons-text-7" aria-selected="true"></i>Display</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-8-tab" data-toggle="tab" href="#tabs-icons-text-8" role="tab" aria-controls="tabs-icons-text-8" aria-selected="false">Message</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-9-tab" data-toggle="tab" href="#tabs-icons-text-9" role="tab" aria-controls="tabs-icons-text-9" aria-selected="false"></i>Restriction</a>
                        </li>
                    </ul>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="tabs-icons-text-1" role="tabpanel" aria-labelledby="tabs-icons-text-1-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>This leave type has own entitlement</option>
                                            <option>This is subtype and uses entitlements from other type</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Consider as</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Time Off</option>
                                            <option>Remote Work</option>
                                        </select>
                                        <!--  IF Remote Work RADIO Transfer to Timesheet as workhours-->
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Duration Unit</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Days</option>
                                            <option>Hours</option>
                                        </select>
                                        <!-- IF Hours RADIO - Display as days (on the basis of working week length) -->
                                        <!-- IN REQUESTING TAB SET NO OF HOURS, IF HOURS is selected  -->
                                    </div>
                                </div>
                                <!-- IF SUBTYPE [[ ACCURAL TABS INHERITED ]] -->
                                <!-- Takes Entitlement from SELECT CREATED LEAVE TYPES  -->
                                <!-- SETS Max Amount Of Days  -->
                            </div>


                            <!--Tab 2  ACCURAL -- Hidden if subtype -->
                            <div class="tab-pane fade" id="tabs-icons-text-2" role="tabpanel" aria-labelledby="tabs-icons-text-2-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Entitlement</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Accured</option>
                                            <option>Unlimited</option>
                                            <option>Undefined</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Calculations</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Estimate Future Entitlement</option>
                                            <option>Calculate from current Day</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Accural Cap </label>
                                        </div>
                                        <!-- if selected Show No. Of Days To cap -->
                                    </div>
                                </div>
                            </div>

                            <!-- TAB # REQUESTING -->

                            <div class="tab-pane fade" id="tabs-icons-text-3" role="tabpanel" aria-labelledby="tabs-icons-text-3-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Min leave duration within one day</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Whole Day</option>
                                            <option>1/2 Day</option>
                                            <option>1/4 Day</option>
                                        </select>
                                        <!-- 
                                        IF HOURS CHOSEN CHANGE SELECTION TO
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                        <option>Half Day</option>
                                        <option>1 Hr</option>
                                        <option>2 hrs</option>
                                        <option>15 Mins</option>
                                        <option>30 Mins</option>
                                        </select>
                                    -->
                                    </div>
                                </div>

                                <!-- Rest Hidden if subtype -->

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Include ... in leave request length</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Every working Day</option>
                                            <option>Every Calendar Day</option>
                                        </select>
                                        <!-- IF (DURATION UNIT HOURS) - 
                                    EVERY CALENDER DAY SET Display  -
                                    NO OF hours per ONE Calendar day 
                                    -->
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Include public holidays in leave request length</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Allow negative entitlement / taking in advance</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- IF Selected (Maximum below the Zero) (INPUT FIELD) Set HOURS -->
                            </div>

                            <!-- TAB 4 CARRY OVER -- Hidden if subtype -->

                            <div class="tab-pane fade" id="tabs-icons-text-4" role="tabpanel" aria-labelledby="tabs-icons-text-4-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="exampleFormControlSelect1">Each absence year starts</label>
                                        <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                            <option>Given Month</option>
                                            <option>Anniversary year</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Day</label>
                                            <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Month</label>
                                            <select class="form-control form-control-sm" id="exampleFormControlSelect1">
                                                <option>January</option>
                                                <option>Febuary</option>
                                                <option>March</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Carry Over Entitlement to next fiscal Year</label>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- TAB 5 Fields $ visibility CHECK IMAGE DOCS -->
                            <div class="tab-pane fade" id="tabs-icons-text-5" role="tabpanel" aria-labelledby="tabs-icons-text-5-tab">
                                <p class="description">Cosby sweater eu banh mi, qui irure terry richardson ex squid. Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui.</p>
                            </div>

                            <!-- TAB 6 ATTACHMENTS -->
                            <div class="tab-pane fade" id="tabs-icons-text-6" role="tabpanel" aria-labelledby="tabs-icons-text-6-tab">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Enable Attachments</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 7 Display -->
                            <div class="tab-pane fade" id="tabs-icons-text-7" role="tabpanel" aria-labelledby="tabs-icons-text-7-tab">
                                <p class="description">Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth.</p>
                                <p class="description">Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse.</p>
                            </div>

                            <!-- TAB MESSAGES -->
                            <div class="tab-pane fade" id="tabs-icons-text-8" role="tabpanel" aria-labelledby="tabs-icons-text-8-tab">
                                <p class="description">Cosby sweater eu banh mi, qui irure terry richardson ex squid. Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui.</p>
                            </div>

                            <!-- TAB Restrictiions  -->
                            <div class="tab-pane fade" id="tabs-icons-text-9" role="tabpanel" aria-labelledby="tabs-icons-text-9-tab">
                                <p class="description">Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection