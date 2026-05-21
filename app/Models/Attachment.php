<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    // Campos permitidos para asignación masiva
    protected $fillable = [
        'post_id', 
        'filename', 
        'original_name', 
        'mime_type', 
        'size', 
        'path'
    ];
}