<div class="mb-3">
    <div class="">
        <div class="mb-3">
            <div class="mb-3"><small>Please read the feature description below and cast your vote!</small></div>

            <div class="small">
            	<div><strong>Title:</strong> <em>{{ $feature->title }}</em></div>
            	<div><strong>Description:</strong></div>
            	<p><em>{{ $feature->description }}</em></p>
        	</div>

        </div>
        <div class="row fw-4 g-1 text-center mb-3">

            <div class="col">
                <input wire:model="rating" type="radio" class="btn-check" name="rating" id="option_1" autocomplete="off" value="1">
                <label class="btn bg-secondary bg-opacity-10 w-100" for="option_1">
                	<i class="bi bi-hand-thumbs-up"></i> Like
                </label>
            </div>
            <div class="col">
            	    <input wire:model="rating" type="radio" class="btn-check" name="rating" id="option_2" autocomplete="off" value="0">
                <label class="btn bg-secondary bg-opacity-10 w-100" for="option_2">
                	<i class="bi bi-hand-thumbs-down"></i> Dislike
                </label>
            </div>

            @include('common.form-feedback', ['name' => 'rating'])
        </div>
        <div class="mb-3">
            <textarea wire:model="description" class="form-control" placeholder="Your opinion here" rows="3"></textarea>
            @include('common.form-feedback', ['name' => 'description'])
        </div>
        <button wire:click="submitFeedback()" type="button" class="w-100 btn btn-primary">Submit Feedback</button>
    </div>
</div>
