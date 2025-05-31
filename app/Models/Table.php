<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $table = 'coffee_tables';

    protected $fillable = [
        'number',
        'capacity',
        'status',
        'notes'
    ];
}
