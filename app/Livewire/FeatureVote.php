<?php

namespace App\Livewire;

use App\Models\App;
use App\Models\Feature;
use Illuminate\Http\Request;
use Livewire\Component;

class FeatureVote extends Component
{
    public $voted;
    public $tried;
    public $showConfirmation = false;
    public string $cid;
    public string $endUserId;
    public string $endUserName;

    public $rating;
    public $description;

    public function mount($clientId, $query)
    {
        $this->cid = $clientId;
        $this->endUserId = $query['id'];
        $this->endUserName = $query['name'];
    }

    public function submitFeedback($userIdentifier = null)
    {
        $fields = $this->validate([
            'rating' => 'bail|required|integer|max:5',
            'description' => 'bail|nullable|max:255',
            'endUserId' => 'bail|required',
            'endUserName' => 'bail|nullable',
        ]);

        $app = App::where('client_id', $this->cid)->first();
        $feature = $this->getFeature($app);

        $feature->votes()->create([
            'end_user_id' => $this->endUserId,
            'end_user_name' => $this->endUserName,

            'vote' => $this->rating,
            'feedback' => $this->description
        ]);

        $this->voted = true;
        $this->showConfirmation = true;
        $this->dispatch('hideConfirmationForFeatureVote');
    }

    public function markFeatureNotTried()
    {
        $fields = $this->validate([
            'rating' => 'bail|nullable',
            'endUserId' => 'bail|required',
            'endUserName' => 'bail|nullable',
        ]);

        $app = App::where('client_id', $this->cid)->first();
        $feature = $this->getFeature($app);

        $feature->votes()->create([
            'end_user_id' => $this->endUserId,
            'end_user_name' => $this->endUserName,
            'vote' => null,
        ]);

        $this->voted = true;
        $this->showConfirmation = true;
        $this->dispatch('hideConfirmationForFeatureVote');
    }

    public function render()
    {
        $app = App::where('client_id', $this->cid)->first();

        $feature = $this->getFeature($app);

        return view('livewire.feature-vote', ['app' => $app, 'feature' => $feature]);
    }

    protected function getFeature($app)
    {
        $endUserId = $this->endUserId;
        return $app->features()
                   ->where(function($query) use($endUserId) {
                        $query->whereNull('end_user_id')->orWhere('end_user_id', '!=', $endUserId);
                    }) // Must not be created by this user
                   ->whereNotNull('campaign_starts_at')->whereNull('campaign_ends_at') // Must be active
                   ->where(function($query) use($endUserId) {
                       $query->whereDoesntHave('votes') // No votes at all
                             ->orWhereDoesntHave('votes', function ($query) use ($endUserId) {
                                $query->where('end_user_id', $endUserId); // Not voted by current user
                        });
                   })
                   ->first();
    }
}
