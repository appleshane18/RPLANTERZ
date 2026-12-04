<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $primaryKey = 'notification_id';
    public $timestamps = false;

    protected $fillable = ['user_id', 'type', 'message', 'is_read', 'date_sent'];

    protected $casts = [
        'is_read' => 'boolean',
        'date_sent' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'notification_id';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
