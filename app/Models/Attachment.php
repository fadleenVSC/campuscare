<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'issue_id',
        'filename',
        'filepath',
        'file_type',
        'file_size',
        'uploaded_by',
        'created_at',
    ];

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}