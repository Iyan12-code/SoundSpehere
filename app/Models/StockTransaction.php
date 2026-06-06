<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['instrument_id', 'transaction_type', 'quantity', 'transaction_date', 'description'];

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
