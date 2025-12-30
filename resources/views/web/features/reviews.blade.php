@extends('web.layout.public')
@section('title', 'Feature Reviews '.config('app.name'))
@section('main')
<div class="container mt-5">
    @include('common.status')
    <div class="mb-2">
    <a href="{{ route('users.dashboard') }}" class=" text-reset">
        <i class="bi bi-house-door"></i> Dashboard
    </a>
    >
    <a href="{{ route('features.list', $feature->app->id) }}">Features</a> > Feature Review
	</div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="">
            <h1 class="h4 mb-1 d-inline border-bottom border-2 border-secondary">Feature Reviews</h1>
        </div>
        <div>
            @if(empty($feature->campaign_starts_at))
            <button onclick="$f=document.getElementById('campaign_form');$f.action='{{ route('features.beginCampaign', [$feature->app->id, $feature->id]) }}';$f.submit()" class="btn btn-primary btn-lg">Launch Campaign</button>
            @elseif(empty($feature->campaign_ends_at))
            <button onclick="$f=document.getElementById('campaign_form');$f.action='{{ route('features.endCampaign', [$feature->app->id, $feature->id]) }}';$f.submit()" class="btn btn-danger btn-lg">Stop Campaign</button>
            @else
            <button onclick="$f=document.getElementById('campaign_form');$f.action='{{ route('features.restartCampaign', [$feature->app->id, $feature->id]) }}';$f.submit()" class="btn btn-primary btn-lg">Restart Campaign</button>
            @endif
        </div>
    </div>
    @if(empty($feature->campaign_starts_at))
    <div class="mt-4 p-3 alert alert-warning">
        Please launch a campaign to start collecting reviews from your app users. The collected reviews will appear below. You have opted for a <strong class="text-capitalize">{{ $feature->vote_type }}</strong> review.
    </div>
    @endif

</div>
<form method="post" class="d-none" id="campaign_form">
    @csrf
    <input type="hidden" name="featureId" value="{{ $feature->id}}">
</form>

<section>
	<div class="container">
		<div class="row">
			<div class="col-3">
				<div class="card card-body">
					<span class="fs-4">{{ $feature->votes()->count('vote');}}</span>
					<div>Total Votes</div>
				</div>
			</div>

            @if($feature->vote_type == 'star')
			<div class="col-3">
				<div class="card card-body">
					<span class="fs-4">{{ number_format($feature->votes()->average('vote'), 2);}}</span>
					<div>Average Feature Rating</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card card-body">
					<span class="fs-4">{{ $feature->votes()->where('vote', '>=', 4)->count() }}</span>
					<div>Users rated 4 stars or above</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card card-body">
					<span class="fs-4">{{ $feature->votes()->where('vote', '<', 2)->count() }}</span>
					<div>User rated 2 stars or below</div>
				</div>
			</div>

            @elseif($feature->vote_type == 'binary')
                <div class="col-3">
                    <div class="card card-body">
                        <span class="fs-4">{{ $feature->votes()->where('vote', 1)->count() }}</span>
                        <div>Total Upvotes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body">
                        <span class="fs-4">{{ $feature->votes()->where('vote', 0)->count() }}</span>
                        <div>Total Downvotes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-body">
                        <span class="fs-4">{{ $feature->votes()->where('vote', 1)->count() - $feature->votes()->where('vote', 0)->count() }}</span>
                        <div>Net Vote</div>
                    </div>
                </div>
            @endif
		</div>

	</div>

</section>

<section class="mt-4">
	<div class="container">

		<div class="{{ $feature->hasActiveCampaigns() ? 'animated-cross-border' : 'border' }} p-5 mb-3">
			<div class="text-center">

                <div>
				<h2 class="fw-light mt-3 mb-2 rounded-2 d-inline-block">
                    &ldquo;{{ $feature->title }}&rdquo;
                </h2>
                    @if(!empty($feature->end_user_id))
                        <p class="small mb-0">This feature request was submited by <strong>{{ $feature->end_user_name }}
                            </strong> {{ $feature->created_at->diffForHumans() }}

                            <p class="small">The campaign started at:
                    {{ $feature->campaign_starts_at }} ({{ $feature->campaign_starts_at ? $feature->campaign_starts_at->diffForHumans() : '' }})
                </p>
                        </p>
                    @endif
                </div>
			</div>

		</div>

	</div>
</section>

<section class="mt-5">
    <div class="container">
        <h5 class="text-capitalize mb-0">Recorded Votes ({{ $feature->vote_type }})</h5>
        <p>This table enlists all the recorded votes from your app</p>

        <div class="card card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Voter</th>
                        <th scope="col">Score</th>
                        <th scope="col">Feedback</th>
                        <th scope="col">Voted at</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feature->votes as $vote)
                    <tr>
                        <th scope="row">{{ $loop->index + 1 }}</th>
                        <td>{{ $vote->end_user_name .' ('. $vote->end_user_id .') ' }}</td>
                        <td>{{ $vote->vote ?? "Didn't Vote" }}</td>
                        <td>{{ $vote->feedback ?? '—' }}</td>
                        <td>{{ $vote->created_at ? $vote->created_at->diffForHumans() : '' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
<style type="text/css">
.animated-cross-border {
    padding: 20px;
    text-align: center;
    border-width: 2px;
    border-style: solid;
    border-image: linear-gradient(90deg, red, orange, yellow, green, blue) 1;
    animation: borderAnimationCross 5s linear infinite;
    border-radius: 10px; /* Rounded corners */
}

@keyframes borderAnimationCross {
    0% {
        border-image-source: linear-gradient(90deg, red, orange, yellow, green, blue);
    }
    25% {
        border-image-source: linear-gradient(180deg, red, orange, yellow, green, blue);
    }
    50% {
        border-image-source: linear-gradient(270deg, red, orange, yellow, green, blue);
    }
    75% {
        border-image-source: linear-gradient(360deg, red, orange, yellow, green, blue);
    }
    100% {
        border-image-source: linear-gradient(90deg, red, orange, yellow, green, blue);
    }
}
</style>
@endsection


