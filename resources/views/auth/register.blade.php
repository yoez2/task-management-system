@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Register</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" name="name" placeholder="Name" class="form-control" value="{{ old('name') }}">
                </div>
                <div class="mb-3">
                    <input type="email" name="email" placeholder="Email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <input type="password" name="password" placeholder="Password" class="form-control">
                </div>
                <div class="mb-3">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
            </form>

            <div class="mt-3"><a href="{{ url('/login') }}">Already have an account? Login</a></div>
        </div>
    </div>
@endsection
