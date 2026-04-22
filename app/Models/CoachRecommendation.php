<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoachRecommendation extends Model
{
    use HasFactory;

    protected $table = "coach_recommendations";

    protected $fillable = [
        'title',
        'content',
        'file_path',
        'visible_to_team_id',
        'published_at',
        'created_by',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function team()
    {
        return $this->belongsTo(Equipo::class, 'visible_to_team_id');
    }
}
