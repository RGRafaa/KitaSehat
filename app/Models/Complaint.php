<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'description',
        'attachment',
        'date',
        'status',
        'staff_notes',
    ];

    // RELATION: Complaint dimiliki oleh Client (User role client)
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // RELATION: Satu complaint bisa punya banyak responses
    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
