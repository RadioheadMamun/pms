<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectPermission extends Model
{
    use HasFactory;
    use SoftDeletes;

    function get_user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    function get_project() {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
