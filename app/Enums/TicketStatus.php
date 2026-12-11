<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Abierto = 'abierto';
    case EnProgreso = 'en_progreso';
    case EsperandoUsuario = 'esperando_usuario';
    case Resuelto = 'resuelto';
    case Cerrado = 'cerrado';

    public function label(): string
    {
        return match ($this) {
            self::Abierto => 'Abierto',
            self::EnProgreso => 'En progreso',
            self::EsperandoUsuario => 'Esperando usuario',
            self::Resuelto => 'Resuelto',
            self::Cerrado => 'Cerrado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Abierto => 'emerald',
            self::EnProgreso => 'blue',
            self::EsperandoUsuario => 'amber',
            self::Resuelto => 'green',
            self::Cerrado => 'gray',
        };
    }
}
