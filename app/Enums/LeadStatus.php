<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Qualified = 'qualified';
    case Proposal = 'proposal';
    case Negotiation = 'negotiation';
    case Won = 'won';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New Inquiry',
            self::Contacted => 'Contacted',
            self::Qualified => 'Qualified',
            self::Proposal => 'Proposal / Quote Sent',
            self::Negotiation => 'Negotiation',
            self::Won => 'Won',
            self::Lost => 'Lost',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::New => 'bg-sky-100 text-sky-800',
            self::Contacted => 'bg-indigo-100 text-indigo-800',
            self::Qualified => 'bg-cyan-100 text-cyan-800',
            self::Proposal => 'bg-purple-100 text-purple-800',
            self::Negotiation => 'bg-amber-100 text-amber-800',
            self::Won => 'bg-emerald-100 text-emerald-800',
            self::Lost => 'bg-rose-100 text-rose-800',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
