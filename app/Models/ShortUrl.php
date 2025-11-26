<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'clicks'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->short_code = $model->short_code ?? \Str::random(6);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
