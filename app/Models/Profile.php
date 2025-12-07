<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'user_data_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userData()
    {
        return $this->belongsTo(UserData::class);
    }
}
