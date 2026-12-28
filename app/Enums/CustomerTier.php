<?php

namespace App\Enums;

enum CustomerTier: string
{
    case Standard = 'standard';
    case Silver = 'silver';
    case Gold = 'gold';
    case Vip = 'vip';
    case B2b = 'b2b';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Standard',
            self::Silver => 'Silver',
            self::Gold => 'Gold',
            self::Vip => 'VIP',
            self::B2b => 'B2B Partner',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Standard => 'bg-gray-100 text-gray-800',
            self::Silver => 'bg-slate-200 text-slate-800',
            self::Gold => 'bg-amber-100 text-amber-800',
            self::Vip => 'bg-purple-100 text-purple-800',
            self::B2b => 'bg-blue-100 text-blue-800',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
