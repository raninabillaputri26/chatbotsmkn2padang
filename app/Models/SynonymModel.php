<?php namespace App\Models;

use CodeIgniter\Model;

class SynonymModel extends Model
{
    protected $table      = 'synonyms';
    protected $primaryKey = 'id_synonym';
    protected $returnType = 'array';
    protected $allowedFields = ['id_intents','synonym'];
    protected $useTimestamps = false;
}
