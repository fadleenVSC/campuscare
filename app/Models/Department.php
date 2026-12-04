<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'head_user_id', 'email', 'slas_hours'];

    public function head()
    {
        return $this->belongsTo(User::class, 'head_user_id');
    }

    public function staff()
    {
        return $this->hasMany(User::class);
    }

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }
}