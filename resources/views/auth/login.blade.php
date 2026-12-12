@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <div class="auth-wrap mx-auto">
        <div class="text-center mb-4">
            <div class="eyebrow mb-2">Welcome back</div>
            <h1 class="h2 fw-bold">Sign in to CareerMatch</h1>
            <p class="text-muted">Your saved resume analysis is waiting for you.</p>
        </div>
        <div class="card p-4 p-md-5">
            @if ($errors->any())
                <div class="alert alert-danger">Please check the sign-in details and try again.</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control form-control-lg" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="current-password">
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <button class="btn btn-primary btn-lg w-100" type="submit">Sign in</button>
            </form>
            <p class="text-center text-muted small mt-4 mb-0">New to CareerMatch? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </div>
@endsection
