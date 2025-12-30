@extends('web.layout.public')
@section('title', 'Create your app')
@section('main')
<div class="container mt-4">

    <div class="breadcrumbs">
        <a href="{{ route('users.dashboard') }}" class="text-decoration-none text-reset">
        <i class="bi bi-house-door"></i> Dashboard > Add New App
    </a>
    </div>
	@include('common.status')
    <div class="card p-4 pt-1 w-50 mx-auto">

        <div class="card-body">
            <div class="text-center mb-4">

                <div><i class="bi bi-stack fs-2"></i></div>

                <h3 class="fw-light">Register Your App</h3>
                <p>These details will help us connect your app to our systems</p>
            </div>
            <div class="mb-3">
                <form method="post" action="{{ route('app.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="app_name" class="mb-1">App Name</label>
                        <input type="text" name="app_name" id="app_name" class="form-control" placeholder="My Todo App">
                        @include('common.form-feedback', ['name' => 'app_name'])
                    </div>
                    <div class="mb-3">
                        <label for="app_url" class="mb-1">App URL</label>
                        <input type="text" name="app_url" id="app_url" class="form-control" placeholder="http://example.com">
                        @include('common.form-feedback', ['name' => 'app_url'])
                    </div>
                    <div class="mb-3">
                        <label for="app_info" class="mb-1">Describe your app</label>
                        <textarea name="app_info" id="app_info" class="form-control" placeholder="My lovely todo app" rows="4"></textarea>
                        @include('common.form-feedback', ['name' => 'app_info'])
                    </div>
                    <div class="">
                        <button type="submit" class="btn btn-primary w-100">Register my app</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
