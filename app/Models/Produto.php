<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'amount',
    ];

    public function transacoes()
    {
        return $this->belongsToMany(Transacao::class, 'transaction_products', 'product_id', 'transaction_id')
            ->withPivot(['quantity', 'unit_amount'])
            ->withTimestamps();
    }
}