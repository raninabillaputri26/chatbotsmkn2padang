<?php namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'logs';
    protected $primaryKey = 'id_logs';
    protected $allowedFields = ['user_input', 'id_intents', 'id_responses', 'confidence_score', 'created_at'];
    protected $useTimestamps = false;
}
