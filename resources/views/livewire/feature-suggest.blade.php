<div>
    @if($suggestFeatureForm == false)
    <div class="container">
        <div class="text-center my-2">OR</div>
        <div class="mb-3">
            <button wire:click="suggestFeature" type="button" class="btn btn-outline-primary w-100">Suggest a new feature</button>
        </div>
    </div>

    @elseif($suggestFeatureForm == true)

    <div class="position-absolute w-100 bg-white stretch-it-full">
        <div class="container">
            <div class="mb-2">
                <a href="#" class="mb-2" wire:click="$set('suggestFeatureForm', false)">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

        @if($featureSubmitted == false)
            <h6>Feature Suggest</h6>
            <p class="small">Once your submit the feature, your peers will be able to vote on it. Note: we'll use your name to let other users know you suggested this feature.</p>
            <div class="card card-body">
                <div class="mb-3">
                    <label for="feature_name">Feature Title</label>
                    <input wire:model="feature_name" type="text" name="feature_name" class="form-control">
                    @include('common.form-feedback', ['name' => 'feature_name'])
                </div>
                <div class="mb-3">
                    <label for="feature_brief">Feature Brief</label>
                    <textarea wire:model="feature_brief" rows="4" class="form-control" placeholder="Describe your feature in brief"></textarea>
                    @include('common.form-feedback', ['name' => 'feature_brief'])
                </div>
                <button class="btn btn-primary" wire:click="submitFeature()">Submit Feature</button>
            </div>
        @else
        <div style="height: 320px;">
            <div class="text-center">
                <h5 class="mb-2">Thank you! <i class="bi bi-heart-fill text-danger"></i></h5>
                <p class="mb-3">Your feature request has been submitted successfully! Your peers will be able to vote on it once it's verified. </p>

                <button wire:click="$('suggestFeatureForm', false)" class="btn btn-light border">Back to home</button>
            </div>
        </div>

        @endif
        </div>
    </div>
    <style type="text/css">
        .stretch-it-full {
            top: 90px;
            left: 0;
            right:0;
        }
    </style>
    @endif
    <script>
    window.addEventListener('startDelay', function () {
        setTimeout(() => {
            @this.set('suggestFeatureForm', false);
        }, 5000);
    });
</script>
</div>
