<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.student_master';

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'mobileno',
        'gradeid',
        'pincode',
        'board',
        'created_at'
    ];

    public $timestamps = false;


    public function boards()
    {
        return $this->belongsTo(Board::class, 'board', 'id');  // Change 'category_id' to 'category'
    }

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
}
