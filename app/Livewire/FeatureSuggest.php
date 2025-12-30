<?php

namespace App\Livewire;

use App\Models\App;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Livewire\Component;

class FeatureSuggest extends Component
{

    public $cid;

    public $suggestFeatureForm = false;
    public $featureSubmitted = false;

    public $feature_name;
    public $feature_brief;
    public $endUserId;
    public $endUserName;

    public function mount($clientId, $query)
    {
        $this->cid = $clientId;
        $this->endUserId = $query['id'];
        $this->endUserName = $query['name'];
    }


    public function suggestFeature()
    {
        $this->suggestFeatureForm = true;
    }

    public function submitFeature()
    {
        $fields = $this->validate([
            'feature_name' => 'bail|required|string|max:150',
            'feature_brief' => 'bail|required|string|max:1500',
            'endUserId' => 'bail|required',
            'endUserName' => 'bail|nullable|string',
        ]);

        $app = App::where('client_id', $this->cid)->first();

        $app->features()->create([
            'title' => $fields['feature_name'],
            'description' => $fields['feature_brief'],
            'vote_type' => 'binary',
            //'image_url' => $imagePath,

            'end_user_id' => $fields['endUserId'],
            'end_user_name' => $fields['endUserName'],
        ]);

        $this->featureSubmitted = true;
        $this->dispatch('startDelay');
    }

    public function render()
    {
        return view('livewire.feature-suggest');
    }
}
