<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProTeam extends Model
{
    use HasFactory;

    protected $table = 'pro_team';

    protected $fillable = [
        'team_name',
        'coach_name',
        'notes',
    ];
}
