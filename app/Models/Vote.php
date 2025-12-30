<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'feature_votes';
    protected $fillable = [
        'feature_id',
        'feedback',
        'vote',

        'end_user_id',
        'end_user_name',
        'end_user_page',

    ];

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
}
