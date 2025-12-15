<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'user_id',
        'address',
        'phone',
        'birth_date',
        'gender',
    ];

    // RELATION: Client punya user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELATION: Client punya banyak complaints
    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'client_id');
    }
}
