<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = [
        'user_id', 'company_id', 'role', 'token', 'accepted'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
