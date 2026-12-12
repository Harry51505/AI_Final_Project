@extends('layouts.app')

@section('title', 'Create account')

@section('content')
    <div class="auth-wrap mx-auto">
        <div class="text-center mb-4">
            <div class="eyebrow mb-2">Start exploring</div>
            <h1 class="h2 fw-bold">Create your account</h1>
            <p class="text-muted">Your resume analysis will be visible only to you.</p>
        </div>
        <div class="card p-4 p-md-5">
            @if ($errors->any())
                <div class="alert alert-danger">Please review the highlighted fields.</div>
            @endif
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control form-control-lg" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control form-control-lg" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="new-password">
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <input class="form-control form-control-lg" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>
                <button class="btn btn-primary btn-lg w-100" type="submit">Create account</button>
            </form>
            <p class="text-center text-muted small mt-4 mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
        </div>
    </div>
@endsection
