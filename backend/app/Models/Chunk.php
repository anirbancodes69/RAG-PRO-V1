<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chunk extends Model
{
    protected $fillable = [
        'document_id', 'content', 'embedding_id'
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
