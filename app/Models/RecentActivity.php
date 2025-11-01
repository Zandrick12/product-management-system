<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'action',
        'created_at',
    ];
    
    protected $casts = [
    'created_at' => 'datetime',
];

    public $timestamps = false; // We’re manually handling created_at
}