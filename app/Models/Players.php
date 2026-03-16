<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Players extends Model
{
    use Notifiable;
    protected $table = 'players';
    public $timestamps = true;
    protected $fillable = ['name', 'age', 'country', 'position', 'salary'];
}
