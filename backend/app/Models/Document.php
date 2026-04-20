<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'user_id', 'name', 'file_path', 'status'
    ];

    public function chunks()
    {
        return $this->hasMany(Chunk::class);
    }
}
