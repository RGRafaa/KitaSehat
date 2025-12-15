<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'staff_id',
        'message',
    ];

    // RELATION: Response milik complaint
    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    // RELATION: Response dibuat oleh staff (User role staff)
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
