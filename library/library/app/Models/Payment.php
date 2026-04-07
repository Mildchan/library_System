<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'fine_id','method','ref_no','slip_path','status','paid_at'
    ];

    protected $dates = ['paid_at'];

    public function fine(){ return $this->belongsTo(Fine::class); }
}
