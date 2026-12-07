<?php

namespace App\Models;

// use Backpack\CRUD\app\Models\Traits\CrudTrait;
use CrudTrait;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    function get_user() {
        return $this->hasMany(ExpensesCategory::class, 'add_user');
    }

    function up_user() {
        return $this->hasMany(ExpensesCategory::class, 'update_user');
    }

    function project() {
        return $this->hasMany(Project::class, 'user');
    }

    function projects() {
        return $this->hasMany(Project::class, 'update_user');
    }
}
