<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id',
        'token',
        'qr_image',
        'status',
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}
