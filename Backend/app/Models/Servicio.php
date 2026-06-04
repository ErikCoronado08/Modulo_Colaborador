<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Servicio extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'servicios';
    protected $guarded = [];
}