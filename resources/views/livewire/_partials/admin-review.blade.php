<div>

        <p>Hi {{ $endUserName }},</p>
        <p>Did you try that <strong>{{ $feature->title }}</strong> feature we rolled out recently?</p>

</div>
<div class="py-2 overflow-hidden">
    <div class="row g-1">
        <div class="col">
            <button wire:click="$set('tried', true)" class="btn w-100 " style="background: #ace997;">
                Yeah! I tried it
            </button>
        </div>
        <div class="col">
            <button wire:click="markFeatureNotTried()" class="btn bg-warning bg-opacity-50 w-100">
                No, not yet!
            </button>
        </div>
    </div>
</div>