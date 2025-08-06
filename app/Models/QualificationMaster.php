<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class QualificationMaster extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.qualification_master';

    protected $fillable = [
        'qualification',
        'status'
        ];

    public $timestamps = false;

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
}
