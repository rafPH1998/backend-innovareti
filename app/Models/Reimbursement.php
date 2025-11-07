<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reimbursement extends Model
{
    protected $fillable = ['user_id', 'status', 'note', 'total', 'approved_by', 'approved_at'];

    public function items(): HasMany
    {
        return $this->hasMany(ReimbursementItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver() : BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
