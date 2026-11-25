<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentRevision extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'content_type',
        'content_id',
        'admin_id',
        'revision_number',
        'previous_content',
        'updated_content',
        'change_note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'previous_content' => 'array',
            'updated_content' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function content()
    {
        return $this->morphTo();
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
