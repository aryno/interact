<div class="card mb-3">
    <div class="card-body">
        <div class="mb-3">
            That's great! We'd request you to kindly share your review on how satisifed are you with the <strong>{{ $feature->title }}</strong> feature.
        </div>
        <div class="row fw-4 g-1 text-center mb-3">
            @foreach(['😡','😐','😊','😄','🎉'] as $key => $emoji)
            <div class="col">
                <input wire:model="rating" type="radio" class="btn-check" name="rating" id="option{{ $key }}" autocomplete="off" value="{{ $loop->index + 1 }}">
                <label class="btn bg-secondary bg-opacity-10" for="option{{ $key }}">{{ $emoji }}</label>
            </div>
            @endforeach
            @include('common.form-feedback', ['name' => 'rating'])
        </div>
        <div class="mb-3">
            <textarea wire:model="description" class="form-control" placeholder="Your feedback here" rows="4"></textarea>
            @include('common.form-feedback', ['name' => 'description'])
        </div>
        <button wire:click="submitFeedback()" type="button" class="w-100 btn btn-primary">Submit Feedback</button>
    </div>
</div>
