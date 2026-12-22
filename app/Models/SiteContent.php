<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillable = ['section', 'data', 'revision', 'updated_by'];

    protected function casts(): array
    {
        return ['data' => 'array', 'revision' => 'integer'];
    }
}
