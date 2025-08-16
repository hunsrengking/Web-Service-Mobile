<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Status extends Model
{
    use HasFactory;
    protected $table = 'status';

    protected $fillable = [
        'name',
        'description',
    ];

    public function banners()
    {
        return $this->hasMany(Banner::class, 'status_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'status_id');
    }
}
