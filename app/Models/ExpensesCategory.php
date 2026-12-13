<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpensesCategory extends Model
{
    use HasFactory, SoftDeletes;

    public function get_user()
    {
        return $this->belongsTo(User::class, 'add_user');
    }

    public function up_user()
    {
        return $this->belongsTo(User::class, 'update_user');
    }

    // One category can have multiple expenses
    public function exp_category()
    {
        return $this->hasMany(Expenses::class, 'expense_type');
    }
}
