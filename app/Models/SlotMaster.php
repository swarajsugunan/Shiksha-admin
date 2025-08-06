<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SlotMaster extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.slot_master';

    protected $fillable = [
        'slotnumber',
        'duration',
        'status'
        ];

    public $timestamps = false;

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
}
