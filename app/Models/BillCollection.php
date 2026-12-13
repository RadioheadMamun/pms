<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillCollection extends Model
{
    use HasFactory;
    use SoftDeletes;

    function get_user() {
        return $this->belongsTo(User::class, 'add_user');
    }

    function up_user() {
        return $this->belongsTo(User::class, 'update_user');
    }

    function get_bill_collection() {
        return $this->belongsTo(Project::class, 'project_name');
    }
}
