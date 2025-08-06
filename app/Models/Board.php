<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Board extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.board_master';

    protected $fillable = [
        'boardname',
        'category',  // Change to 'category' to match the column in the table
        'status', 
    ];

    public $timestamps = false;

    public function categories()
    {
        return $this->belongsTo(CategoryMaster::class, 'category', 'id');  // Change 'category_id' to 'category'
    }

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
}
