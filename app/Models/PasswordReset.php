<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordReset extends Model
{
    // Pastikan nama tabel di database memang 'password_resets'
    protected $table = 'password_resets';

    protected $fillable = [
        'user_id',
        'token',
        'status',
        'requested_at'
    ];

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id'); // Pastikan foreign key benar
    }

    /**
     * Scope untuk mengambil request yang berstatus 'pending'
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    protected $casts = [
        'requested_at' => 'datetime',
    ];
    
}