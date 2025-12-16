<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilkProductionTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'cow_id',
        'morning_target',
        'afternoon_target',
        'evening_target',
        'total_daily_target',
        'start_date',
        'end_date',
    ];

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }
}
