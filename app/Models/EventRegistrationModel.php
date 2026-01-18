<?php
namespace App\Models;

use CodeIgniter\Model;

class EventRegistrationModel extends Model
{
    protected $table = 'event_registrations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['event_id', 'name', 'email', 'phone', 'created_at', 'updated_at'];
}
