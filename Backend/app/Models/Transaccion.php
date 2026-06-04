<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Transaccion extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'transacciones';
    protected $guarded = [];
}