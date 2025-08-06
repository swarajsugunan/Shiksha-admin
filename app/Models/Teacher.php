<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Teacher extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.teacher_master';

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'mobileno',
        'highest_qualification',
        'gender',
        'experience',
        'highspeed_internet',
        'photo',
        'status'
    ];

    public $timestamps = false;

    protected $casts = [
        'highspeed_internet' => 'boolean',
    ];

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
    
}
