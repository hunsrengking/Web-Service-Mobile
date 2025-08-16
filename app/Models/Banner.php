<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banner';

    protected $fillable = [
        'title',
        'image',
        'description',
        'status_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'create_at',
        'update_at',
        'deleted_at',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}