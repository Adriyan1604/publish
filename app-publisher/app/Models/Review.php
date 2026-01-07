<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_id',
        'name',
        'rating',
        'comment',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(MobileApp::class, 'app_id');
    }
}
