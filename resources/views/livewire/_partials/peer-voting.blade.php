<div>
    <div>
        <p>Hey,</p>
        <p class="small">One of the users of the app <em>{{ $feature->end_user_name }}</em> just submitted a new feature request: <strong>{{ $feature->title }}</strong></p>
        <p class="mb-0">Would you like to review and vote it?</p>
    </div>
</div>
<div class="py-2 overflow-hidden">
    <div class="row g-1">
        <div class="col">
            <button wire:click="$set('tried', true)" class="btn w-100 " style="background: #ace997;">
                Yeah! sure...
            </button>
        </div>
        <div class="col">
            <button class="btn bg-warning bg-opacity-50 w-100">
                Maybe later
            </button>
        </div>
    </div>
</div>
