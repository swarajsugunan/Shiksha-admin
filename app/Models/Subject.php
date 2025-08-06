<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.subject_master';

    protected $fillable = [
        'subjectname',
        'category',
        'class',
        'status',
    ];

    public $timestamps = false;

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
    
}
