@extends('backend.admin.layouts.app')
@push('css')
    <link href="{{asset('backend/css/auth.css')}}" rel="stylesheet">
@endpush
    


                            <div class="wrapper">
                                <div class="auth-content">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <div class="mb-4">
                                                <img class="brand" src="{{asset('backend/img/logo/logo_nganha.png')}}" alt="bootstraper logo" style="width: 200px; height: 200px;">
                                            </div>
                                            <h6 class="mb-4 text-muted">
                                                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="list-style-type: none;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                                                
                                                
                                            </h6>
                                            <form action="{{ route('check_login') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="mb-3 text-start">
                                                    <label for="email" class="form-label">Email address</label>
                                                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Please, enter your email !">
                                                     @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label for="password" class="form-label">Password</label>
                                                    <input type="password" class="form-control" placeholder="Enter your password" required name="password" value="{{ old('password') }}">
                                                      @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <div class="form-check">
                                                    <input class="form-check-input" name="remember" type="checkbox" value="" id="check1" {{ old('remember') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="check1">
                                                        Remember me on this device
                                                    </label>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary mb-4" style="width:100%">Login</button>
                                            </form>
                                            {{-- <p class="mb-2 text-muted">Forgot password? <a href="forgot-password.html">Reset</a></p>
                                            <p class="mb-0 text-muted">Don't have account yet? <a href="signup.html">Signup</a></p> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>


@push('script')
     
     <script src="{{asset('backend/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
@endpush


   

