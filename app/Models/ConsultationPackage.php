<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationPackage extends Model
{
    protected $fillable = ['name', 'description', 'duration_minutes', 'price', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function sessions()
    {
        return $this->hasMany(ConsultationSession::class, 'package_id');
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
