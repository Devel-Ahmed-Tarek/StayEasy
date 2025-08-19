@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="d-sm-flex align-items-center justify-content-between py-3">
            <h5 class=" mb-0 text-gray-800 pl-3">{{ __('Addon Install') }}</h5>
            <ol class="breadcrumb py-0 m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>

                <li class="breadcrumb-item"><a href="{{ route('admin.profile') }}">{{ __('Addon Install') }}</a></li>
            </ol>
        </div>
    </div>


    <!-- Row -->
    <div class="row mt-3">
        <!-- Datatables -->
        <div class="col-lg-12">
            @include('includes.admin.form-success')
            <div class="card mb-4">
                <div class="card-body">
                   
                    <form class="geniusform" action="{{ route('aadmin-addon-submit') }}" method="POST"
                        enctype="multipart/form-data">

                        @include('includes.admin.form-both')

                        {{ csrf_field() }}

                        <div class="form-group">
                            <label for="zip_file">{{ __('Enter Addon Zip File') }} *</label>
                            <input class="form-control" name="zip_file" id="zip_file"
                                placeholder="{{ __('Enter Purchase Code') }}" required="" value="" type="file">
                        </div>
                        <button type="submit" id="submit-btn" class="btn btn-primary">{{ __('Install Addon') }}</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!--Row-->
@endsection
