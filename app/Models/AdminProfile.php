<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class AdminProfile extends Model
{
    use Notifiable;

    protected $table = 'admin_profiles';

    protected $fillable = [
        'login_username',
        'profile_username',
    ];
}
