<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_name',
        'tour_venue',
        'tour_date',
        'tour_max_participants',
        'tour_description',
        'user_id',
    ];

    public function participants()
    {
    return $this->belongsToMany(User::class, 'participants', 'tour_id', 'user_id')
                ->withPivot('par_status')
                ->withTimestamps();
    }
}
