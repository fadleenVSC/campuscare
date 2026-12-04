<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['issue_id', 'changed_by', 'old_status', 'new_status', 'note', 'created_at'];

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}