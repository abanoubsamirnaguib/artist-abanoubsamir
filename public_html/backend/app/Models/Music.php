<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;
    public $guarded = [];
    protected $table = 'Music';

    public function getImagePathAttribute()
    {
        return asset('uploads/Music_images/'. $this->image);
    }

    public function getTrackPathAttribute()
    {
        return asset('uploads/Music_Tracks/'. $this->track);
    }
}
