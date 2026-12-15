<?php

namespace App\Enums;

enum StockMovementType: string
{
    case Initial = 'initial';
    case In = 'in';
    case Adjustment = 'adjustment';
    case Sale = 'sale';

    public function label(): string
    {
        return match ($this) {
            self::Initial => 'Stok Awal',
            self::In => 'Barang Masuk',
            self::Adjustment => 'Penyesuaian (Stok Opname)',
            self::Sale => 'Penjualan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Initial => 'secondary',
            self::In => 'success',
            self::Adjustment => 'warning',
            self::Sale => 'primary',
        };
    }
}
