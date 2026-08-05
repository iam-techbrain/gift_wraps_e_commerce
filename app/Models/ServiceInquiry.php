<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'service_title',
        'name',
        'email',
        'phone',
        'message',
        'status',
        'admin_response',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    /**
     * Get the user that submitted the inquiry.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the related service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
