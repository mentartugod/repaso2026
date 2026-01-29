<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;
class Profile extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'user_id','phone','address','birth_date'
    ];

    protected $allowIncluded = ['user'];
    protected $allowFilter   = ['user_id','phone','address','birth_date'];
    protected $allowSort     = ['user_id','phone','address','birth_date'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
