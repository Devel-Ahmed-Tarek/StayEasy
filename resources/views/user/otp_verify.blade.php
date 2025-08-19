@extends('layouts.front')

@push('css')
@endpush

@section('content')
    <section class="gray">
        <div class="container">
            <div class="row align-items-start justify-content-center">
                <div class="col-xl-5 col-lg-8 col-md-12">
                    <div class="signup-screen-wrap">
                        <div class="signup-screen-single">
                            <div class="text-center mb-4">
                                <h4 class="m-0 ft-medium">@lang('Login Otp Verification')</h4>
                            </div>
                            <form class="submit-form" id="loginform" action="{{ route('user.login.otp.submit') }}"
                                method="POST">
                                @includeIf('includes.user.form-both')
                                @csrf
                                <div class="row gy-3">
                                    <div class="form-group">
                                        <label class="mb-1">@lang('Enter Your Otp')</label>
                                        <input type="text" name="otp" class="form-control rounded"
                                            placeholder="@lang('Enter Your 6 Digit Otp')" required>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit"
                                            class="btn btn-md full-width theme-bg text-light rounded ft-medium">
                                            @lang('Login') <div class="spinner-border formSpin" role="status"></div>
                                        </button>
                                    </div>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================ Call To Action ================================== -->
    @includeIf('partials.front.cta')
    <!-- ============================ Call To Action End ================================== -->
@endsection

@push('js')
@endpush
