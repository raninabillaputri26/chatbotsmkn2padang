<?php namespace App\Models;

use CodeIgniter\Model;

class ResponseModel extends Model
{
    protected $table = 'responses';
    protected $primaryKey = 'id_responses';
    protected $allowedFields = ['id_intents', 'text'];
}
