<?php

namespace App\Models;

use App\Models\Vote;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
class Feature extends Model
{
    use HasFactory;
    protected $table = 'app_features';

    // Required Fields
    protected $fillable = [
        'title',
        'description',
        'image_url',
        'app_id',
        'vote_type',
        'end_user_id',
        'end_user_name',

        'campaign_starts_at',
        'campaign_ends_at',
    ];

    protected $casts = [
        'campaign_starts_at' => 'datetime'
    ];

    // Validation method
    public static function validate($data)
    {
        return Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'vote_type' => 'required',
        ]);
    }

    public function app()
    {
        return $this->belongsTo(App::class, 'app_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }


    public function hasActiveCampaigns()
    {
        return !empty($this->campaign_starts_at) && empty($this->campaign_ends_at);
    }

    public function hasFreshCampaigns()
    {
        return empty($this->campaign_starts_at) && empty($this->campaign_ends_at);
    }

    public function hasFinisheddCampaigns()
    {
        return !empty($this->campaign_starts_at) && !empty($this->campaign_ends_at);
    }

    /**
     * Check whether a feature has been voted by a user
     */
    public function hasBeenVotedBy($endUserId)
    {
        return $this->votes()->where('end_user_id', $endUserId)->exists();
    }
}
