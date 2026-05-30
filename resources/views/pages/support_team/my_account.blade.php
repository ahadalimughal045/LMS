@extends('layouts.master')
@section('page_title', 'My Account')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">My Account</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted font-size-sm font-weight-semibold"><i class="icon-user mr-1 text-primary"></i> Change account password or manage profile details</span>
                @if(Qs::userIsPTA())
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 font-weight-bold" data-toggle="modal" data-target="#manage-profile-modal">
                        <i class="icon-plus2 mr-2"></i> Manage Profile
                    </button>
                @endif
            </div>

            <div class="row">
                <div class="col-md-8">
                    <form method="post" action="{{ route('my_account.change_pass') }}">
                        @csrf @method('put')

                        <div class="form-group row">
                            <label for="current_password" class="col-lg-3 col-form-label font-weight-semibold">Current Password <span class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <input id="current_password" name="current_password"  required type="password" class="form-control" >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-lg-3 col-form-label font-weight-semibold">New Password <span class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <input id="password" name="password"  required type="password" class="form-control" >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password_confirmation" class="col-lg-3 col-form-label font-weight-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <input id="password_confirmation" name="password_confirmation"  required type="password" class="form-control" >
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 font-weight-bold">Submit form <i class="icon-paperplane ml-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(Qs::userIsPTA())
        <!-- Manage Profile Modal -->
        <div class="modal fade" id="manage-profile-modal" tabindex="-1" role="dialog" aria-labelledby="manage-profile-modal-label" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="manage-profile-modal-label"><i class="icon-user mr-2 text-primary"></i> Manage Profile</h5>
                        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form enctype="multipart/form-data" method="post" action="{{ route('my_account.update') }}">
                            @csrf @method('put')

                            <div class="form-group row">
                                <label for="name" class="col-lg-3 col-form-label font-weight-semibold">Name</label>
                                <div class="col-lg-9">
                                    <input disabled="disabled" id="name" class="form-control" type="text" value="{{ $my->name }}">
                                </div>
                            </div>

                            @if($my->username)
                                <div class="form-group row">
                                    <label for="username" class="col-lg-3 col-form-label font-weight-semibold">Username</label>
                                    <div class="col-lg-9">
                                        <input disabled="disabled" id="username" class="form-control" type="text" value="{{ $my->username }}">
                                    </div>
                                </div>
                            @else
                                <div class="form-group row">
                                    <label for="username" class="col-lg-3 col-form-label font-weight-semibold">Username </label>
                                    <div class="col-lg-9">
                                        <input id="username" name="username"  type="text" class="form-control" >
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row">
                                <label for="email" class="col-lg-3 col-form-label font-weight-semibold">Email </label>
                                <div class="col-lg-9">
                                    <input id="email" value="{{ $my->email }}" name="email"  type="email" class="form-control" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="phone" class="col-lg-3 col-form-label font-weight-semibold">Phone </label>
                                <div class="col-lg-9">
                                    <input id="phone" value="{{ $my->phone }}" name="phone"  type="text" class="form-control" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="phone2" class="col-lg-3 col-form-label font-weight-semibold">Telephone </label>
                                <div class="col-lg-9">
                                    <input id="phone2" value="{{ $my->phone2 }}" name="phone2"  type="text" class="form-control" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="address" class="col-lg-3 col-form-label font-weight-semibold">Address </label>
                                <div class="col-lg-9">
                                    <input id="address" value="{{ $my->address }}" name="address"  type="text"  class="form-control" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label font-weight-semibold">Change Photo </label>
                                <div class="col-lg-9">
                                    <input accept="image/*" type="file" name="photo" class="form-input-styled" data-fouc>
                                </div>
                            </div>

                            <div class="text-right mt-3">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 font-weight-bold">Submit form <i class="icon-paperplane ml-2"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    </div>

    {{--My Profile Ends--}}

@endsection
