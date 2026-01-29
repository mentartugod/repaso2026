<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;
class Appointment extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'user_id','doctor_id','appointment_date','status'
    ];

    protected $allowIncluded = ['user','doctor'];
    protected $allowFilter   = ['user_id','doctor_id','appointment_date','status'];
    protected $allowSort     = ['user_id','doctor_id','appointment_date','status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
