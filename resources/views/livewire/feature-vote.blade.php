<div>
    @if($feature && !$feature->hasBeenVotedBy($endUserId) && $showConfirmation == false)
    <div class="position-absolute w-100 bg-white stretch-it-full" style="min-height:500px;">
        <div class="container">
            <div class="card card-body">
            <div class="mb-2">
                <a href="#" class="mb-2" wire:click="$set('tried', null)">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
            <div>
                {{-- When there is a feature but has not been voted yet --}}
                @if(empty($tried))

                    {{-- Who created the feature--}}
                    @if(empty($feature->end_user_id))
                        @include('livewire._partials.admin-review')
                    @else
                        @include('livewire._partials.peer-voting')
                    @endif

                @elseif($tried == false)
                    Okay no worries.. you can try that feature it's now available on {{ $app->name }}
                @else
                    @if(empty($feature->end_user_id))
                        @include('livewire._partials.star-review')
                    @else
                        @include('livewire._partials.binary-review')
                    @endif
                @endif
            </div>
        </div>
    </div>
    @endif

    @if($showConfirmation == true)
        <div class="position-absolute w-100 bg-white stretch-it-full" style="min-height:500px;">
        <div class="container">
            <div class="card card-body">
                <div class="mb-2">
                    <a href="#" class="mb-2" wire:click="$set('showConfirmation', false)">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <div>
                    Thank you! <i class="bi bi-heart-fill text-danger"></i>
                    <div>We'll try to further improve upon our product and features.</div>
                </div>
            </div>
        </div>
    @endif


    <style type="text/css">
        .stretch-it-full {
            top: 90px;
            left: 0;
            right:0;
        }
    </style>

    <script>
        window.addEventListener('hideConfirmationForFeatureVote', function () {
            setTimeout(() => {
                    @this.set('showConfirmation', false);
            }, 3000);
        });
    </script>

</div>
