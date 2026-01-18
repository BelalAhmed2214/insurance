<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'ssn',
        'file_path',
        'secure_link',
    ];
    public function getFileNameAttribute()
    {
        return basename($this->file_path);
    }
}
