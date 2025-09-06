<?php

namespace App\Models;

use CodeIgniter\Model;

class DestinationModel extends Model
{
    protected $table      = 'destinations';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'description',
        'location',
        'latitude',
        'longitude',
        'category_id',
        'owner_id'
    ];
}
