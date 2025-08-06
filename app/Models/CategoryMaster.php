<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryMaster extends Model
{
    use HasFactory;

    protected $table = 'shikshaonline.category_master';

    protected $fillable = [
        'categoryname'
        ];

    public $timestamps = false;

    public function boards()
    {
        return $this->hasMany(Board::class, 'category', 'id');
    }

    public function statuses()
    {
        return $this->belongsTo(Status_Master::class, 'status', 'id');
    }
}
