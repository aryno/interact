@extends('web.layout.public')
@section('title', 'Create Feature - '.config('app.name'))
@section('main')
<div class="container">
    <div class="row mt-5">
        @include('common.status')
        <div class="col-sm-10 col-xl-8 m-auto">
            <!-- Title -->
            <div class="mb-4 text-center">
                <h1 class="fs-2 mt-4">Add a new feature</h1>
                <p>You're adding a new feature to your app <strong>{{ $app->name }}</strong></p>
            </div>
            <form action="{{ route('features.store', $app->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" value="{{ $app->id }}" name='app_id'>
                <div class="mb-4">
                    <label for="fortitle" class="form-label">Title *</label>
                    <div class="input-group border">
                        <input name="title" type="text" class="form-control" placeholder="Title" id="fortitle" value="{{ old('title', $feature->title ?? '') }}">
                    </div>
                    @include('common.form-feedback', ['name' => 'title'])
                </div>
                <div class="mb-4">
                    <label for="vote_type" class="form-label">Vote Type</label>
                    <select name="vote_type" id="vote_type" class="form-select" required>
                        <option value="star" selected>Rate 1 to 5</option>
                        <option value="single">Single</option>
                        <option value="binary">Like & Dislike</option>
                    </select>
                    @include('common.form-feedback', ['name' => 'vote_type'])
                </div>
                <div class="mb-4">
                    <label for="description" class="form-label">Description *</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Feature description here" id="description">{{old('description')}}</textarea>
                    @include('common.form-feedback', ['name' => 'description'])
                </div>
                <div class="mb-4">
                    <label for="image">Image URL</label>
                    <input type="file" name="image" id="image" class="form-control">
                    @if(isset($feature) && $feature->image)
                    <img src="{{ asset('storage/app/public/images' . $feature->image) }}" alt="Current Image" class="img-fluid mt-2" style="max-width: 200px;">
                    @endif

                    @include('common.form-feedback', ['name' => 'image'])
                </div>
                <button type="submit" class="btn btn-primary">{{ isset($feature) ? 'Update Feature' : 'Create New Feature' }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
