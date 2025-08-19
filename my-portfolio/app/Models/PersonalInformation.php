<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalInformation extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'about_me',
    ];
}
