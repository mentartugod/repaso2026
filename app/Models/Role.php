<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Role extends Model
{


    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name'
    ];


    protected $allowIncluded = ['users'];
    protected $allowFilter   = ['name'];
    protected $allowSort     = ['name'];


    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
