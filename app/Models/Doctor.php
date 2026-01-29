<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;
class Doctor extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name','specialty'
    ];

    protected $allowIncluded = ['appointments'];
    protected $allowFilter   = ['name','specialty'];
    protected $allowSort     = ['name','specialty'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
