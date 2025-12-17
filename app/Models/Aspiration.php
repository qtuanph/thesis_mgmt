<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Batch;

class Aspiration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'batch_id',
        'lecturer_id_1',
        'lecturer_id_2',
        'note',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function lecturer1()
    {
        return $this->belongsTo(User::class, 'lecturer_id_1');
    }

    public function lecturer2()
    {
        return $this->belongsTo(User::class, 'lecturer_id_2');
    }
}
