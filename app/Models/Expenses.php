<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expenses extends Model
{
    use HasFactory, SoftDeletes;

    // Get associated project
    public function get_project()
    {
        return $this->belongsTo(Project::class, 'project');
    }

    // Get associated expense category
    public function exp_category()
    {
        return $this->belongsTo(ExpensesCategory::class, 'expense_type');
    }

    // Get user who created the expense
    public function get_user()
    {
        return $this->belongsTo(User::class, 'add_user');
    }

    // Get user who last updated the expense
    public function up_user()
    {
        return $this->belongsTo(User::class, 'update_user');
    }
}
