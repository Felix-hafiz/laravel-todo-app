<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasUuids;
    use HasFactory;

    protected $fillable = ['message', 'completed'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
