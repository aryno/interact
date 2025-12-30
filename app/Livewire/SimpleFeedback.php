<?php

namespace App\Livewire;

use App\Models\App;
use Livewire\Component;

class SimpleFeedback extends Component
{
    public string $endUserId;
    public string $endUserName;

    public $feedbackText;


    public function mount($clientId, $query)
    {
        $this->cid = $clientId;
        $this->endUserId = $query['id'];
        $this->endUserName = $query['name'];
    }


    public function render()
    {
        $app = App::where('client_id', $this->cid)->first();

        return view('livewire.simple-feedback', compact('app'));
    }
}
