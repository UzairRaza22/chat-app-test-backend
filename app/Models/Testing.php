<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Testing extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'testing';
    protected $fillable = ['text', 'sender_id', 'created_at'];
}