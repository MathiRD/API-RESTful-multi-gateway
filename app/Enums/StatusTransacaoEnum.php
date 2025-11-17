<?php

namespace App\Enums;

enum StatusTransacaoEnum: string
{
    case APROVADA = 'aprovada';
    case RECUSADA = 'recusada';
    case ERRO_GATEWAY = 'erro_gateway';
    case REEMBOLSADA = 'reembolsada';
}