<?php

namespace App\Models;

use App\Enums\StatusTransacaoEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transacao extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'client_id',
        'gateway_id',
        'external_id',
        'status',
        'amount',
        'card_last_numbers',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'client_id');
    }

    public function gateway()
    {
        return $this->belongsTo(Gateway::class);
    }

    public function produtos()
    {
        return $this->belongsToMany(Produto::class, 'transaction_products', 'transaction_id', 'product_id')
            ->withPivot(['quantity', 'unit_amount'])
            ->withTimestamps();
    }

    public function marcarComoReembolsada(): void
    {
        $this->status = StatusTransacaoEnum::REEMBOLSADA->value;
        $this->save();
    }
}