@extends('web.layout.public')
@section('title', 'Feature List - '.config('app.name'))
@section('main')
<div class="container w-75 mt-5">
    <a href="{{ route('users.dashboard') }}" class=" text-reset">
        <i class="bi bi-house-door"></i> Dashboard
    </a>
    > Features
    <div><br></div>
    <div class="mb-3 d-flex justify-content-between">
        <h5>{{ $app->name }} Features List</h5>
        <a href="{{ route('features.create', $app->id) }}" class="btn btn-primary float-end">+ Add Feature</a>
    </div>
    @if($app->features->isEmpty())
    <div class="alert alert-warning alert-dismissible fade show mb-2" role="alert">
        You haven't associated any features with the app. Please add a new feature to request reviews from users.
    </div>
    @else
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Feature</th>
                <th>Review Type</th>
                <th scope="col">Description</th>
                <th>Created by</th>
                <th scope="col">Status</th>
                <th scope="col">Campaign</th>
                <th scope="col">Added</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($app->features as $feature)
            <tr>
                <th scope="row">{{ $loop->index + 1 }}</th>
                <td style="width:300px;">
                    <img class="border rounded-2" src="{{ url('/storage/'.$feature->image_url) }}" class="" width="40" height="40" onerror="this.onerror=null; this.classList.add('p-2'); this.src='{{ asset('images/v4.jpeg') }}'">
                    <a class="small text-decoration-none text-reset" href="{{ route('features.reviews', [$app->id, $feature->id]) }}">{{ $feature->title }}</a>
                </td>
                <td class="text-capitalize">{{ $feature->vote_type }}</td>
                <td class="small">{{ Str::limit($feature->description, 15) }}</td>

                <td class="small">
                    @if(empty($feature->end_user_name) && empty($feature->end_user_id))
                    You
                    @else
                    <strong>{{ $feature->end_user_name }} ({{ $feature->end_user_id }})</strong>
                    @endif
                </td>
                <td class="text-capitalize">{{ $feature->status }}</td>

                <td class="text-capitalize">
                    @if($feature->hasActiveCampaigns())
                        <span class="badge bg-success text-white">Running</span>
                    @elseif($feature->hasFreshCampaigns())
                        <span class="badge bg-warning text-white">Inactive</span>
                    @elseif($feature->hasFinisheddCampaigns())
                        <span class="badge bg-info">Over</span>
                    @endif

                </td>
                <td class="small">{{ $feature->created_at->diffForHumans() }}</td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('features.reviews', [$app->id, $feature->id]) }}">Reviews</a></li>
                        </ul>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
