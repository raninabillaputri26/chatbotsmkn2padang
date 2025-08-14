<?php namespace App\Models;

use CodeIgniter\Model;

class IntentModel extends Model
{
    protected $table      = 'intents';
    protected $primaryKey = 'id_intents';
    protected $returnType = 'array';
    protected $allowedFields = ['keyword','description','category','created_at'];
    protected $useTimestamps = false;
}
