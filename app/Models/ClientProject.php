<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientProject extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'milestones_json' => 'array',
        ];
    }
}
