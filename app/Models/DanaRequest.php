<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanaRequest extends Model
{
    protected $fillable = [
        'user_id',
        'doc_number',
        'title',
        'description',
        'amount',
        'urgency',
        'status',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'gemini_analysis'
    ];

    // Relasi ke User yang membuat pengajuan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke detail item barang
    public function items(): HasMany
    {
        return $this->hasMany(DanaRequestItem::class);
    }

    // Relasi ke alur multi-approval
    public function approvals(): HasMany
    {
        return $this->hasMany(DanaRequestApproval::class);
    }
}
