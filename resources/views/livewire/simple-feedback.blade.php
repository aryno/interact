<div>
    <div class="card card-body">
        <div>
            <strong>Hi! {{ Str::words($this->endUserName, 1) }}</strong>
        </div>

        <p>Hope you doing great!</p>
        <p class="small">Is there anything you'd like to share about {{ $app->name }}? Let us know how we can make your experience better!</p>

        <div class="mb-3">
            <textarea rows="4" class="form-control" placeholder="Yeah! I would like to talk about..."></textarea>
        </div>

        <button type="button" class="btn btn-outline-warning w-100">Submit</button>
    </div>
</div>
