<?php

namespace App\Models;

use CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory;
    use SoftDeletes;

    function get_project() {
        return $this->hasMany(Expenses::class, 'project');
    }

    function get_user() {
        return $this->belongsTo(User::class, 'user');
    }

    function up_user() {
        return $this->belongsTo(User::class, 'update_user');
    }

    function project_permission() {
        return $this->hasMany(ProjectPermission::class, 'project_id');
    }

    function get_bill_collection() {
        return $this->hasMany(BillCollection::class, 'project_name');
    }
}
