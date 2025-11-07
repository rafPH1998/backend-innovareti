<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReimbursementItem extends Model
{
    protected $fillable = ['reimbursement_id', 'expense_type_id', 'amount','description'];

    public function expenseType() : BelongsTo
    {
        return $this->belongsTo(ExpenseType::class);
    }
}
