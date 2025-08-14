<?php namespace App\Models;

use CodeIgniter\Model;

class PatternModel extends Model
{
    protected $table = 'patterns';
    protected $primaryKey = 'id_pattern';
    protected $allowedFields = ['id_intents', 'pattern'];
}
